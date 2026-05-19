<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Toko Klontong</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border-radius: 12px;
        }

        .table td, .table th {
            vertical-align: middle;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <h3 class="mb-4">📊 Dashboard Toko Klontong</h3>

    {{-- STATISTIK --}}
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5>Total Barang</h5>
                    <h2>{{ $totalBarang }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5>Stok Aman</h5>
                    <h2>{{ $stokMasihAman }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5>Stok Menipis</h5>
                    <h2>{{ $stokMenipis->count() }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- ALERT --}}
    @if($stokMenipis->count() > 0)
    <div class="alert alert-warning">
        ⚠ Ada barang dengan stok menipis!
    </div>
    @endif

    {{-- TABLE STOK MENIPIS --}}
    @if($stokMenipis->count() > 0)
    <div class="card mb-4 shadow">
        <div class="card-header bg-warning">
            <strong>Barang Stok Menipis</strong>
        </div>
        <div class="card-body table-responsive">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokMenipis as $item)
                    <tr>
                        <td>{{ $item->nama_barang }}</td>
                        <td><span class="badge bg-danger">{{ $item->stok }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
    @endif

    {{-- SEMUA BARANG --}}
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            Data Barang
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barang as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->stok }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>