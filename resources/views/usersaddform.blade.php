@extends('layout.main')
@section('title', 'Tambah User')
@section('content')

<div class="mb-4">
    <h4 class="font-weight-bold mb-1">Tambah Data User</h4>
    <small class="text-muted">Masukkan informasi pengguna baru</small>
</div>

<div class="row">
    <div class="col-md-12"> 

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <form action="/users/savedata" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="Masukkan nama user" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="Masukkan email" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>

                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control">
                        <small class="text-muted">Format JPG / PNG</small>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="/users" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
