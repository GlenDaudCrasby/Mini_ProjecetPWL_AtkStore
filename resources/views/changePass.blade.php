@extends('layout.main')
@section('title', 'Change Password')

@section('content')
<h4 class="mb-4">Ganti Password</h4>

<div class="card">
    <div class="card-body">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="/changePass/update" method="post">
            @csrf

            <div class="form-group">
                <label>Password Lama</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>

            <button class="btn btn-primary">
                <i class="bi bi-shield-lock"></i> Ubah Password
            </button>
        </form>

    </div>
</div>
@endsection
