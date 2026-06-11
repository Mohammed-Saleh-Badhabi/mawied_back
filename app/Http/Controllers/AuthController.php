<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {

        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();

       
        $fieldType = filter_var($data['login'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'phone_number';

        $credentials = [
            $fieldType => $data['login'],
            'password' => $data['password'],
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $user = Auth::user();

            if ($user->role === 'admin' && $user->is_active) {
                $request->session()->regenerate();
                return redirect()->intended('/dashboard');
            }

            Auth::logout();

            $errorMessage = !$user->is_active
                ? 'عذراً، هذا الحساب غير مفعل حالياً.'
                : 'عذراً، لوحة التحكم مخصصة للمسؤولين فقط.';

            return back()
                ->withErrors(['login' => $errorMessage])
                ->withInput();
        }

        return back()
            ->withErrors(['login' => 'بيانات غير صحيحة.'])
            ->withInput();
    }

    public function logout(Request $request)
    {

        Auth::logout();


        $request->session()->invalidate();


        $request->session()->regenerateToken();


        return redirect('/');
    }
}
