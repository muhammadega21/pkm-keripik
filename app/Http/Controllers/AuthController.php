<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function registerView()
    {
        return view('pages.auth.register', [
            'title' => 'Register'
        ]);
    }

    public function loginView()
    {
        return view('pages.auth.login', [
            'title' => 'Login'
        ]);
    }

    public function registerStore(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|string|min:6|confirmed',
            'address'     => 'nullable',
            'province_id' => 'nullable|exists:provinces,id',
            'regency_id'  => 'nullable|exists:regencies,id',
            'district_id' => 'nullable|exists:districts,id',
            'village_id'  => 'nullable|exists:villages,id',
            'zip_code'    => 'nullable|max:10',
            'phone_number' => 'nullable|string|max:15',
        ], [
            'name.required'        => 'Nama harus diisi',
            'email.required'       => 'Email harus diisi',
            'email.unique'         => 'Email sudah terdaftar',
            'password.required'    => 'Password harus diisi',
            'password.min'         => 'Password minimal 6 karakter',
            'password.confirmed'   => 'Password tidak sama',
            'province_id.exists'   => 'Provinsi tidak valid',
            'regency_id.exists'    => 'Kota/Kabupaten tidak valid',
            'district_id.exists'   => 'Kecamatan tidak valid',
            'village_id.exists'    => 'Desa/Kelurahan tidak valid',
            'zip_code.max'         => 'Kode Pos maksimal 10 karakter',
            'phone_number.max'     => 'Nomor telepon maksimal 15 karakter',
        ]);

        User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'address'     => $request->address,
            'province_id' => $request->province_id,
            'regency_id'  => $request->regency_id,
            'district_id' => $request->district_id,
            'village_id'  => $request->village_id,
            'zip_code'    => $request->zip_code,
            'phone_number' => $request->phone_number,
        ]);

        return redirect(route('login'))->with('success', 'Akun berhasil dibuat');
    }

    public function loginStore(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Login berhasil, selamat datang kembali!');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->id)
                ->orWhere('email', $googleUser->email)
                ->first();

            if (!$user) {
                $user = User::create([
                    'name'      => $googleUser->name,
                    'email'     => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password'  => null,
                ]);
            }

            Auth::login($user);

            return redirect()->route('dashboard')
                ->with('success', 'Login dengan Google berhasil!');
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Terjadi kesalahan saat login Google.');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
