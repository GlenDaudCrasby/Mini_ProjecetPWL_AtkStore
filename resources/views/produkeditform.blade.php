@extends('layout.main')
@section('title', 'Edit Produk')
@section('content')

<div class="mb-4">
    <h4 class="mb-1">Edit Data Produk</h4>
    <small class="text-muted">Perbarui informasi produk alat tulis kantor</small>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="/produk/saveDataProduk/{{ $produk->id }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" value="{{ $produk->kode_barang }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="{{ $produk->nama_barang }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Merek</label>
                        <input type="text" name="merek" class="form-control" value="{{ $produk->merek }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Warna</label>
                        <input type="text" name="warna" class="form-control" value="{{ $produk->warna }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}">
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ $produk->deskripsi }}</textarea>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label>Gambar Produk</label>
                        <div class="d-flex ">
                            <input type="file" name="Gambar" class="">

                            @if($produk->Gambar)
                                <img src="{{ asset('storage/Gambar/'.$produk->Gambar) }}" 
                                     class="rounded border"
                                     width="100" height="100">
                            @else
                                <img src="{{ asset('storage/Gambar/noImage.png') }}" 
                                     class="rounded border"
                                     width="120" height="120">
                            @endif
                        </div>
                        <small class="text-muted d-block mt-2">
                            Biarkan kosong jika tidak ingin mengganti gambar
                        </small>
                    </div>
                </div>

            </div>

            <hr>

            <div class="d-flex justify-content-between">
                <a href="/produk" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
