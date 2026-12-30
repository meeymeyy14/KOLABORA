<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    // Menampilkan halaman profil
    public function show()
    {
        return view('profil.show', [
            'user' => Auth::user(),
        ]);
    }

    // Memperbarui data profil
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'no_hp'  => 'required|max:20',
            'alamat' => 'required',
        ]);

        $user->update($data);

        return redirect()->route('profil')
            ->with('success_profil', 'Profil berhasil diperbarui.');
    }

    // Mengganti password
    public function updatePassword(Request $request)
    {
        $request->validateWithBag('password', [
            'password_lama' => 'required',
            'password'      => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (! Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.',
            ], 'password');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profil')
            ->with('success_password', 'Password berhasil diganti.');
    }
}