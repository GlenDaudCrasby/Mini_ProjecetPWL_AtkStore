<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">

    <title>@yield('title')</title>

    <!-- Custom Style -->
    <style>
        body {
            background-color: #f4f6f9;
            font-family: "Segoe UI", sans-serif;
        }

        /* Topbar */
        .topbar {
            background: linear-gradient(90deg, #4e73df, #224abe);
            color: #fff;
        }

        /* Sidebar */
        .sidebar {
            background-color: #ffffff;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }

        .sidebar .nav-link {
            color: #495057;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover {
            background-color: #e9ecef;
        }

        .sidebar .nav-link.active {
            background-color: #4e73df;
            color: #fff;
        }

        /* Content Card */
        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .content-card .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #eee;
            font-weight: 600;
        }

        /* Dropdown user */
        .user-btn {
            background-color: rgba(255,255,255,0.15);
            color: #fff;
            border: none;
        }

        .user-btn:hover {
            background-color: rgba(255,255,255,0.25);
        }
    </style>
</head>

<body>

<div class="container-fluid">

    <!-- TOPBAR -->
    <div class="row">
        <div class="col-md-12 py-3 topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 ml-2">
                <i class="bi bi-pencil-square"></i> ATK Store
            </h5>

            <div class="dropdown mr-3">
                <button class="btn user-btn dropdown-toggle" type="button" data-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                </button>

                <div class="dropdown-menu dropdown-menu-right p-3">
                    <div class="media mb-2">
                        <img src="{{Auth::user()->foto
                        ?asset('storage/foto/'.Auth::user()->foto)
                        :asset('storage/foto/no_image.png')}}"
                             width="45" height="45" class="rounded-circle mr-2">

                        <div class="media-body">
                            <strong>{{Auth::user()->name}}</strong>
                            <small class="d-block text-muted">
                                <i class="bi bi-clock"></i> 12:00
                            </small>
                        </div>
                    </div>

                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="/changePass">
                        <i class="bi bi-gear"></i> Setting
                    </a>
                    <a class="dropdown-item text-danger" href="/logout">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN -->
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-3">
            <div class="nav flex-column mt-3">
                <a class="nav-link {{($key =='home') ? 'active':''}}" href="/home">
                    <i class="bi bi-house"></i> Home
                </a>
                <a class="nav-link {{($key =='produk') ? 'active':''}}" href="/produk">
                    <i class="bi bi-box-seam"></i> Produk
                </a>
                <a class="nav-link {{($key =='users') ? 'active':''}}" href="/users">
                    <i class="bi bi-people"></i> Users
                </a>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-4">
            <div class="card content-card">
                <div class="card-header">
                    @yield('title')
                </div>
                <div class="card-body">
                    @yield('content')
                </div>
            </div>
        </div>

    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>

<script>
    new DataTable('#example');
</script>

</body>
</html>
