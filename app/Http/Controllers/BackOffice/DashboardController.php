<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use App\Models\Pesanan;
class DashboardController extends Controller
{
    public function index()
    {
        $ringkasan = [
            'produk'       => Produk::count(),
            'kategori'     => Kategori::count(),
            'pesanan_baru' => Pesanan::where('status', 'baru')->count(),
            'produk_aktif' => Produk::where('status', 'aktif')->count(),
            'admin_aktif'  => User::where('role', 'admin')->count(),
            'perlu_dikirim' => Pesanan::perluDikirim()->count(),   // ← Pertemuan 14
        ];

        return view('back_office.dashboard', compact('ringkasan'));
    }
}
