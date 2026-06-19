<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        $departemens = Departemen::all();
        return view('auth.register', compact('departemens'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:8|confirmed',
            'jabatan'        => 'required|string|max:100',
            'no_telepon'     => 'nullable|string|max:20',
            'id_departemen'  => 'required|exists:departemen,id_departemen',
        ], [
            'email.unique'         => 'Email sudah terdaftar.',
            'password.confirmed'   => 'Konfirmasi password tidak cocok.',
            'password.min'         => 'Password minimal 8 karakter.',
            'id_departemen.exists' => 'Departemen tidak valid.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('user');

        Pegawai::create([
            'user_id'       => $user->id,
            'id_departemen' => $request->id_departemen,
            'nama_pegawai'  => $request->name,
            'email'         => $request->email,
            'no_telepon'    => $request->no_telepon,
            'jabatan'       => $request->jabatan,
            'is_active'     => true,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Registrasi berhasil! Selamat datang.');
    }
}
