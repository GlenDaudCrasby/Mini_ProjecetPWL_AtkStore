<!doctype html>
<html lang="en">
<head>
    <title>Katalog Produk ATK</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .product-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            transition: transform .2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-img {
            height: 200px;
            object-fit: cover;
        }

        .price {
            color: #28a745;
            font-weight: 600;
            font-size: 1.1rem;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="container-fluid bg-info py-4 mb-4">
    <div class="container text-white">
        <h3 class="mb-0">Katalog Alat Tulis Kantor</h3>
        <small>Produk pilihan untuk kebutuhan kantor Anda</small>
    </div>
</div>

<!-- CONTENT -->
<div class="container">
    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
        ← Kembali ke Pencarian
         </a>
    </div>


    <div class="row">
        @foreach($atk as $q)
        <div class="col-md-4 mb-4">
            <div class="card product-card h-100">

                @if($q->Gambar)
                    <img src="{{ asset('storage/Gambar/'.$q->Gambar) }}"
                         class="card-img-top product-img"
                         alt="{{ $q->nama_barang }}">
                @else
                    <img src="{{ asset('storage/Gambar/noImage.png') }}"
                         class="card-img-top product-img"
                         alt="No Image">
                @endif

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mb-1">{{ $q->nama_barang }}</h5>

                    <small class="text-muted">
                        {{ $q->merek }} • {{ $q->warna }}
                    </small>

                    <div class="mt-3 price">
                        Rp {{ number_format($q->harga, 0, ',', '.') }}
                    </div>
                </div>

            </div>
        </div>
        @endforeach

    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>
