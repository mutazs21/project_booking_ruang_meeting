<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pegawai = $user->pegawai;
        $departemens = Departemen::all();
        return view('profil.index', compact('user', 'pegawai', 'departemens'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'          => 'required|string|max:255',
            'jabatan'       => 'required|string|max:100',
            'no_telepon'    => 'nullable|string|max:20',
            'id_departemen' => 'required|exists:departemen,id_departemen',
            'password'      => 'nullable|min:8|confirmed',
        ]);

        $user->update(['name' => $request->name]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $pegawai = $user->pegawai;

        if ($pegawai) {
            $pegawai->update([
                'nama_pegawai'  => $request->name,
                'jabatan'       => $request->jabatan,
                'no_telepon'    => $request->no_telepon,
                'id_departemen' => $request->id_departemen,
            ]);
        } else {
            Pegawai::create([
                'user_id'       => $user->id,
                'id_departemen' => $request->id_departemen,
                'nama_pegawai'  => $request->name,
                'email'         => $user->email,
                'no_telepon'    => $request->no_telepon,
                'jabatan'       => $request->jabatan,
                'is_active'     => true,
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
