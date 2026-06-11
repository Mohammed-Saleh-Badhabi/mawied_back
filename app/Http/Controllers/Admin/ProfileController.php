<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Save the FCM token for the admin web dashboard.
     */
    public function saveFCMToken(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        /** @var \App\Models\User|null $user */
        $user = $request->user();
        
        if ($user) {
            $user->fcm_token = $request->token;
            $user->save();
        }

        return response()->json(['success' => true]);
    }

}
