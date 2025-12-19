@extends('layout.main')
@section('title', 'Produk')
@section('content')
<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 font-weight-bold">Data Produk ATK</h4>
        <small class="text-muted">Kelola data alat tulis kantor</small>
    </div>
    <a href="produk/addproduk" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Produk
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
            <table id="example" class="table table-hover table-bordered align-middle" style="width:100%">
                <thead class="thead-light">
                    <tr class="text-center">
                        <th width="40">No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Merek</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Warna</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($produk as $index => $p)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $p->kode_barang }}</td>
                        <td class="font-weight-bold">{{ $p->nama_barang }}</td>
                        <td>{{ $p->merek }}</td>

                        <td>
                            <span class="badge badge-success">
                                Rp {{ number_format($p->harga,0,',','.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge badge-info">{{ $p->stok }}</span>
                        </td>

                        <td>{{ $p->warna }}</td>

                        <td>
                            <small class="text-muted">
                                {{ Str::limit($p->deskripsi, 50) }}
                            </small>
                        </td>

                        <td class="text-center">
                            @if($p->Gambar)
                                <img src="{{ asset('storage/Gambar/'.$p->Gambar) }}"
                                     class="rounded shadow-sm"
                                     width="70" height="70"
                                     style="object-fit: cover;">
                            @else
                                <img src="{{ asset('storage/Gambar/noImage.png') }}"
                                     class="rounded"
                                     width="70" height="70">
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="/produk/editproduk/{{ $p->id }}"
                               class="btn btn-sm btn-warning mb-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <a href="/produk/deleteproduk/{{ $p->id }}"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus produk ini?')">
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
