<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comunation;

class ComunationController extends Controller
{
    /**
     * جلب روابط التواصل لعرضها في التطبيق
     */
    public function index()
    {
        // نستخدم select لجلب العنوان والرابط فقط (لا نحتاج لتواريخ الإنشاء هنا لتقليل حجم البيانات)
        $links = Comunation::select('title', 'url')->get();

        return response()->json([
            'success' => true,
           
            'data'    => $links
        ], 200);
    }
}
