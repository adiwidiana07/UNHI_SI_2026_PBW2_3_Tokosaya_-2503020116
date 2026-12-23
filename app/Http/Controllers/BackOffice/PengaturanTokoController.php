<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\PengaturanToko;
use Illuminate\Http\Request;

class PengaturanTokoController extends Controller
{
    public function edit()
    {
        return view('back_office.pengaturan_toko.edit', ['toko' => PengaturanToko::utama()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_toko' => ['required', 'string', 'max:100'],
            'alamat'    => ['required', 'string', 'max:255'],
            'telepon'   => ['nullable', 'string', 'max:30'],
            'email'     => ['nullable', 'email', 'max:100'],

            // Wilayah Indonesia: lintang −11 s.d. 6, bujur 95 s.d. 141
            'lintang'   => ['required', 'numeric', 'between:-11,6'],
            'bujur'     => ['required', 'numeric', 'between:95,141'],
            'zoom'      => ['required', 'integer', 'between:3,21'],
        ], [
            'lintang.between' => 'Lintang harus di wilayah Indonesia (−11 sampai 6). Apakah lintang dan bujur tertukar?',
            'bujur.between'   => 'Bujur harus di wilayah Indonesia (95 sampai 141). Apakah lintang dan bujur tertukar?',
        ]);

        PengaturanToko::utama()->update($data);

        return back()->with('sukses', 'Pengaturan toko berhasil disimpan.');
    }
}
