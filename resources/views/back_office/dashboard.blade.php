@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Selamat datang, {{ auth()->user()->name }}!</h3>
                </div>
                <div class="card-body">
                    <p class="mb-0">
                        Anda berhasil masuk ke back office <strong>Wibu Store</strong>.
                        Berikut ringkasan toko saat ini.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $ringkasan['produk'] }}</h3>
                    <p>Total Produk</p>
                </div>
                <i class="small-box-icon bi bi-box-seam-fill"></i>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $ringkasan['kategori'] }}</h3>
                    <p>Kategori</p>
                </div>
                <i class="small-box-icon bi bi-tags-fill"></i>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $ringkasan['produk_aktif'] }}</h3>
                    <p>Produk Aktif</p>
                </div>
                <i class="small-box-icon bi bi-check-circle-fill"></i>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>{{ $ringkasan['admin_aktif'] }}</h3>
                    <p>Admin Aktif</p>
                </div>
                <i class="small-box-icon bi bi-person-fill-gear"></i>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3>{{ $ringkasan['pesanan_baru'] }}</h3>
                    <p>Pesanan Baru</p>
                </div>
                <i class="small-box-icon bi bi-bag-fill"></i>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>{{ $ringkasan['perlu_dikirim'] }}</h3>
                    <p>Perlu Dikirim</p>
                </div>
                <i class="small-box-icon bi bi-truck"></i>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header d-flex align-items-center">
            <h3 class="card-title mb-0">Kalender Agenda</h3>
            <span class="ms-auto small text-secondary">Pilih tanggal untuk menambah · seret untuk memindah</span>
        </div>
        <div class="card-body">
            <div id="pesanKalender" class="alert d-none py-2" role="status"></div>

            {{-- Pengembangan N.1.4 --}}
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="tampilDikirim" checked>
                <label class="form-check-label" for="tampilDikirim">Tampilkan pesanan yang sudah dikirim</label>
            </div>

            <div id="kalender"
                 data-url-data="{{ route('back-office.agenda.data') }}"
                 data-url-simpan="{{ route('back-office.agenda.store') }}"
                 data-url-agenda="{{ route('back-office.agenda.update', 'ID_AGENDA') }}"></div>

            <div class="d-flex flex-wrap gap-3 mt-3 small">
                @foreach (\App\Models\Agenda::LABEL as $jenis => $label)
                    <span><span class="d-inline-block rounded me-1" style="width:12px;height:12px;background:{{ \App\Models\Agenda::WARNA[$jenis] }}"></span>{{ $label }}</span>
                @endforeach
                <span><span class="d-inline-block rounded me-1" style="width:12px;height:12px;background:#C62828"></span>Pesanan perlu dikirim</span>
                <span><span class="d-inline-block rounded me-1" style="width:12px;height:12px;background:#7F1D1D"></span>Perlu dikirim, lebih dari 2 hari</span>
                <span><span class="d-inline-block rounded me-1" style="width:12px;height:12px;background:#CED4DA"></span>Sudah dikirim</span>
            </div>
        </div>
    </div>

    @include('back_office.dashboard._modal-agenda')
@endsection

{{-- Berkas FullCalendar (CSS & JS) sudah dimuat di layouts/admin.blade.php --}}
@push('js')
    <script src="{{ asset('back_office/js/kalender.js') }}"></script>
@endpush
