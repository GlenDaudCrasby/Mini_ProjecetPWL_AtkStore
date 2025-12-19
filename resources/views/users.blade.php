@extends('layout.main')

@section('title', 'Users')

@section('content')

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 font-weight-bold">Data Users</h4>
        <small class="text-muted">Manajemen pengguna sistem</small>
    </div>
    <a href="users/addform" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah User
    </a>
</div>

<!-- ALERT -->
@if(session('alert'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>{{ session('alert') }}</strong>
    <button type="button" class="close" data-dismiss="alert">
        <span>&times;</span>
    </button>
</div>
@endif

<!-- CARD -->
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table id="example" class="table table-hover table-bordered" style="width:100%">
                <thead class="thead-light">
                    <tr class="text-center">
                        <th width="40">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Foto</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($usr as $idx => $u)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>

                        <td class="font-weight-bold">
                            {{ $u->name }}
                        </td>

                        <td>
                            <span class="text-muted">{{ $u->email }}</span>
                        </td>

                        <td class="text-center">
                            @if($u->foto)
                                <img src="{{ asset('storage/foto/'.$u->foto) }}"
                                     class="rounded-circle shadow-sm"
                                     width="100" height="100"
                                     style="object-fit: cover;">
                            @else
                                <img src="{{ asset('storage/foto/noImage.png') }}"
                                     class="rounded-circle"
                                     width="55" height="55">
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="/users/deleteuser/{{$u->id}}"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus user ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
