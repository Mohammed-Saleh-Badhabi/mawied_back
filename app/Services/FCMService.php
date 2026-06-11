<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class FCMService
{
    /**
     * إرسال إشعار لمستخدم واحد باستخدام Firebase V1 API
     */
    public static function send(string $fcmToken, string $title, string $body, array $data = []): bool
    {
        $accessToken = self::getAccessToken();

        if (!$accessToken) {
            Log::error('FCM: فشل الحصول على Access Token.');
            return false;
        }

        // استخراج Project ID من ملف الخدمة
        $serviceAccount = json_decode(file_get_contents(storage_path('app/firebase/service-account.json')), true);
        $projectId = $serviceAccount['project_id'];

        try {
            $response = Http::withToken($accessToken)
                ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
                    'message' => [
                        'token' => $fcmToken,
                        'notification' => [
                            'title' => $title,
                            'body'  => $body,
                        ],
                        'data' => (object) array_map('strval', $data), // تحويل القيم لنصوص لأن FCM تقبل نصوص فقطيتطلب ذلك
                        'android' => [
                            'priority' => 'high',
                            'notification' => [
                                'sound' => 'default',
                            ],
                        ],
                        'apns' => [
                            'payload' => [
                                'aps' => [
                                    'sound' => 'default',
                                ],
                            ],
                        ],
                    ],
                ]);

            if ($response->successful()) {
                Log::info("FCM V1: تم إرسال الإشعار بنجاح.");
                return true;
            }

            Log::error("FCM V1 Error: " . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error("FCM V1 Exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * إرسال إشعار لعدة مستخدمين
     * ملاحظة: V1 API لا يدعم multicast بشكل مباشر مثل Legacy، لذا نرسلها في حلقة تكرارية
     * أو يمكن استخدام الـ Topics إذا كان العدد كبيراً جداً.
     */
    public static function sendMulticast(array $fcmTokens, string $title, string $body, array $data = []): bool
    {
        $success = true;
        foreach (array_filter($fcmTokens) as $token) {
            if (!self::send($token, $title, $body, $data)) {
                $success = false;
            }
        }
        return $success;
    }

    /**
     * توليد Access Token باستخدام ملف Service Account (Pure PHP)
     */
    private static function getAccessToken()
    {
        // استخدام الكاش لتجنب توليد توكن جديد في كل طلب (التوكن صالح لـ 3600 ثانية)
        return Cache::remember('fcm_access_token', 3500, function () {
            $filePath = storage_path('app/firebase/service-account.json');
            
            if (!file_exists($filePath)) {
                Log::error("FCM: ملف firebase-service-account.json غير موجود.");
                return null;
            }

            $serviceAccount = json_decode(file_get_contents($filePath), true);
            
            $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);
            
            $now = time();
            $payload = json_encode([
                'iss'   => $serviceAccount['client_email'],
                'scope' => 'https://www.googleapis.com/auth/cloud-platform',
                'aud'   => 'https://oauth2.googleapis.com/token',
                'iat'   => $now,
                'exp'   => $now + 3600,
            ]);

            $base64UrlHeader  = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
            $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

            $signature = '';
            openssl_sign($base64UrlHeader . "." . $base64UrlPayload, $signature, $serviceAccount['private_key'], 'SHA256');
            $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

            $jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;

            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ]);

            if ($response->successful()) {
                return $response->json('access_token');
            }

            Log::error("FCM Token Error: " . $response->body());
            return null;
        });
    }
}
