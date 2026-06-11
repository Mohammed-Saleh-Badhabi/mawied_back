<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        return view('settings.index', [
            'pageTitle'  => ' الاعدادات ',
            'hedarTitle' => ' الاعدادات',
            'user'       => $request->user(),
        ]);
    }


    public function edit_profile(Request $request)
    {
        return view('settings.edit_profile', [
            'pageTitle'  => 'تعديل الملف الشخصي',
            'hedarTitle' => 'تعديل الملف الشخصي',
            'user'       => $request->user(),
        ]);
    }



    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();


        $validated = $request->validated();


        $user->name = $validated['name'];
        $user->phone_number = $validated['phone_number'];
        $user->email = $validated['email'];


        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('settings.index')->with('success', 'تم تحديث البيانات بنجاح!');
    }
}
