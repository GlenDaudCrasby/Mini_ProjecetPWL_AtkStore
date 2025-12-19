<!doctype html>
<html lang="en">
<head>
    <title>Pencarian Produk</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .search-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="container-fluid bg-info py-4 mb-4">
    <div class="container text-white">
        <h3 class="mb-0">Katalog Alat Tulis Kantor</h3>
        <small>Temukan produk berdasarkan kata kunci</small>
    </div>
</div>

<!-- SEARCH FORM -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card search-card">
                <div class="card-body">

                    <form action="/search" method="get">
                        @csrf

                        <label for="cari">Masukkan Kata Kunci</label>

                        <div class="input-group">
                            <input type="text"
                                   name="q"
                                   class="form-control"
                                   placeholder="Contoh: pulpen, buku, spidol">

                            <div class="input-group-append">
                                <button class="btn btn-success" type="submit">
                                    Cari
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>
