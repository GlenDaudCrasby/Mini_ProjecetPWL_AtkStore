@extends('layout.main')

@section('title', 'Home')

@section('content')

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="jumbotron bg-white shadow-sm rounded">
            <div class="row align-items-center">

                <!-- FOTO USER -->
                <div class="col-md-2 text-center mb-3 mb-md-0">
                    @if(Auth::user()->foto)
                        <img src="{{ asset('storage/foto/'.Auth::user()->foto) }}"
                             class=" img-thumbnail"
                             style="width: 150px; height: 150px; object-fit: cover;"
                             alt="Foto User">
                    @else
                        <img src="{{ asset('storage/foto/default.png') }}"
                             class="rounded-circle img-thumbnail"
                             style="width: 100px; height: 100px; object-fit: cover;"
                             alt="Foto Default">
                    @endif
                </div>

                <!-- TEXT -->
                <div class="col-md-10">
                    <h4 class="font-weight-bold mb-1">
                        Selamat Datang, {{ Auth::user()->name }} 👋
                    </h4>
                    <p class="text-muted mb-0">
                        Ini adalah halaman utama sistem penjualan Alat Tulis Kantor.
                        Gunakan menu di samping untuk mengelola data.
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white font-weight-bold">
                Informasi Sistem
            </div>
            <div class="card-body">
                <p class="mb-2">
                    Sistem ini digunakan untuk mengelola data produk alat tulis kantor dan pengguna
                </p>
                <p class="mb-0 text-muted">
                    Silakan gunakan menu di sidebar untuk mengakses fitur yang tersedia.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
