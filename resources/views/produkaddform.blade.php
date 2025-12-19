@extends('layout.main')

@section('title', 'Tambah Produk')

@section('content')

<!-- HEADER -->
<div class="mb-4">
    <h4 class="font-weight-bold mb-1">Form Penambahan Produk</h4>
    <small class="text-muted">Masukkan data alat tulis kantor</small>
</div>

<div class="row">
    <div class="col-md-12"> 

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="/produk/adddataproduk" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kode Barang</label>
                                <input type="text" name="kode_barang" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Merek</label>
                                <input type="text" name="merek" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Warna</label>
                                <input type="text" name="warna" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga</label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Deskripsi</label>
                                <input type="text" name="deskripsi" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Gambar Produk</label>
                                <input type="file" name="Gambar" class="form-control">
                                <small class="text-muted">Format JPG / PNG</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="/produk" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Tambah Produk
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
