<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if ($request->method() == 'GET') {
            return view('auth.login', ["message" => ""]);
        }
        else if ($request->method() == 'POST') {
            $data = $request->only('email', 'password');
            if (Auth::attempt($data, true)) {
                return redirect("/");
            }
            else {
                return view("auth.login", ["message" => "Kullanıcı adı veya şifre hatalı"]);
            }
        }
    }

    public function register(Request $request)
    {
        if ($request->method() == 'GET') {
            return view('auth.register');
        }
        else if ($request->method() == 'POST') {
            $data = $request->only('username', 'email', 'password', 'passwordConfirm', 'icon');
            // todo check password ==
            $data['password'] = Hash::make($data['password']);
            $u = User::create([
                "name" => $data['username'],
                "email" => $data['email'],
                "icon" => $data['icon'],
                "password" => $data['password']
            ]);
            Auth::login($u, true);
            return redirect("/")->with('register', 'Kaydınız başarılı şimdi giriş yapınız');
        }
    }

    public function logout()
    {
        Auth()->logout();
        return redirect(route('login'))->with('login', 'Oturum başarıyla kapatıldı');
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user(); // Giriş yapan kullanıcıyı al

        // Form verilerini doğrulama
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed', // Şifre doğrulama
            'icon' => 'nullable|string', // Sadece ikon adı geliyor
        ]);

        // Kullanıcı bilgilerini güncelle
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];

        // Eğer yeni şifre girildiyse, şifreyi güncelle
        if (!empty($validatedData['password'])) {
            $user->password = Hash::make($validatedData['password']);
        }

        // İkon adı geldiyse güncelle
        if (!empty($validatedData['icon'])) {
            $user->icon = $validatedData['icon'];
        }

        $user->save();

        // Auth içindeki kullanıcıyı da güncelle (özellikle ikon için önemli)
        Auth::setUser($user);

        return redirect()->route('profile.edit')->with('success', 'Profil bilgileri başarıyla güncellendi.');
    }
}
