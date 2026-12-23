@extends('layouts.app')

@section('title', __('web.kontak'))

@section('content')

<section id="kontak" class="py-10">
    <div class="container mx-auto px-4">

        <!-- Judul -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">
                {{ __('web.kontak_judul') }}
            </h1>
            <p class="text-gray-txt">
                {{ __('web.kontak_sub') }}
            </p>
        </div>

        <!-- Informasi dan Formulir -->
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Informasi Kontak -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white p-6 rounded-lg shadow-lg">

                    <h3 class="text-lg font-semibold mb-6">
                        {{ __('web.info_toko') }}
                    </h3>

                    <div class="space-y-6">

                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-primary mt-1 mr-4"></i>
                            <div>
                                <p class="font-semibold mb-1">
                                    {{ __('web.alamat') }}
                                </p>
                                <p>{{ $toko->alamat }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-phone-alt text-primary mt-1 mr-4"></i>
                            <div>
                                <p class="font-semibold mb-1">
                                    {{ __('web.telepon') }}
                                </p>
                                <p>{{ $toko->telepon ?? '+62 812-3456-7890' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-envelope text-primary mt-1 mr-4"></i>
                            <div>
                                <p class="font-semibold mb-1">
                                    {{ __('web.email') }}
                                </p>
                                <a href="mailto:{{ $toko->email ?? 'halo@wibustore.id' }}" class="underline">
                                    {{ $toko->email ?? 'halo@wibustore.id' }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-clock text-primary mt-1 mr-4"></i>
                            <div>
                                <p class="font-semibold mb-1">
                                    {{ __('web.jam_buka') }}
                                </p>
                                <p>{{ __('web.jam_buka1') }}</p>
                                <p>{{ __('web.jam_buka2') }}</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Formulir Kontak -->
            <div class="w-full lg:w-2/3">
                <div class="bg-white p-6 rounded-lg shadow-lg">

                    <h3 class="text-lg font-semibold mb-6">
                        {{ __('web.kirim_pesan') }}
                    </h3>

                    <form class="space-y-4">

                        <div class="space-y-4 md:flex md:space-x-4 md:space-y-0">

                            <div class="md:flex-1">
                                <label for="name"
                                    class="block text-sm font-medium text-gray-700">
                                    {{ __('web.nama_lengkap') }}
                                </label>

                                <input type="text" id="name" name="name"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                            </div>

                            <div class="md:flex-1">
                                <label for="email"
                                    class="block text-sm font-medium text-gray-700">
                                    {{ __('web.email') }}
                                </label>

                                <input type="email" id="email" name="email"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                            </div>

                        </div>

                        <div>
                            <label for="subject"
                                class="block text-sm font-medium text-gray-700">
                                {{ __('web.subjek') }}
                            </label>

                            <input type="text" id="subject" name="subject"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        </div>

                        <div>
                            <label for="message"
                                class="block text-sm font-medium text-gray-700">
                                {{ __('web.pesan') }}
                            </label>

                            <textarea id="message" name="message" rows="5"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm"></textarea>
                        </div>

                        <div>
                            <button type="submit"
                                class="bg-primary hover:bg-transparent border border-transparent hover:border-primary text-white hover:text-primary font-semibold py-2 px-4 rounded-full focus:outline-none">
                                {{ __('web.kirim_pesan') }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>

        <!-- Google Maps -->
        <div class="mt-10 bg-white p-6 rounded-lg shadow-lg">

            <div class="mb-5">
                <h3 class="text-xl font-semibold mb-2">
                    Lokasi {{ $toko->nama_toko }}
                </h3>

                <p class="text-gray-txt">
                    Temukan lokasi toko kami melalui Google Maps.
                </p>
            </div>

            <!-- Peta -->
            @if ($toko->urlSematan())

                <div class="wadah-peta">
                    <iframe
                        src="{{ $toko->urlSematan() }}"
                        title="Peta lokasi {{ $toko->nama_toko }}"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>
                </div>

            @else

                <div class="peta-cadangan">
                    <i class="fas fa-map-marked-alt text-4xl text-primary mb-3"></i>
                    <p class="font-semibold mb-2">Peta belum tersedia</p>
                    <p class="mb-0">Gunakan tombol <strong>Buka di Google Maps</strong> untuk melihat lokasi toko.</p>
                </div>

            @endif

            <!-- Tombol Google Maps: selalu tampil, tidak butuh kunci API -->
            <div class="grup-tombol-peta">

                <a href="{{ $toko->urlBukaPeta() }}"
                   target="_blank"
                   rel="noopener"
                   class="tombol-peta tombol-utama">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    Buka di Google Maps
                </a>

                <a href="{{ $toko->urlPetunjukArah() }}"
                   target="_blank"
                   rel="noopener"
                   class="tombol-peta">
                    <i class="fas fa-directions mr-2"></i>
                    Petunjuk Arah
                </a>

            </div>

        </div>

    </div>
</section>

@endsection

{{-- Tailwind TailStore sudah dikompilasi: kelas yang belum pernah dipakai
     (gap-3, border-dashed, p-8, dll.) tidak ada di styles.css, jadi gaya peta ditulis sendiri. --}}
@push('styles')
<style>
    .wadah-peta { position: relative; width: 100%; aspect-ratio: 16 / 9; border-radius: .5rem; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.15); }
    .wadah-peta iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .peta-cadangan { border: 2px dashed #cbd5e1; border-radius: .5rem; padding: 2rem; text-align: center; color: #475569; background: #f8fafc; }
    .grup-tombol-peta { display: flex; flex-direction: column; gap: .75rem; margin-top: 1.25rem; }
    .tombol-peta { flex: 1; display: block; text-align: center; padding: .75rem 1rem; border-radius: .5rem; border: 1px solid var(--color-primary, #ff0042); color: var(--color-primary, #ff0042); font-weight: 600; transition: opacity .15s, background-color .15s, color .15s; }
    .tombol-peta:hover { background: var(--color-primary, #ff0042); color: #fff; }
    .tombol-utama { background: var(--color-primary, #ff0042); color: #fff; }
    .tombol-utama:hover { opacity: .9; }
    @media (min-width: 640px) { .grup-tombol-peta { flex-direction: row; } }
    @media (max-width: 640px) { .wadah-peta { aspect-ratio: 4 / 3; } }
</style>
@endpush
