<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Admin Panel</span>
        <a href="/logout" class="btn btn-outline-light">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Dashboard Admin</h3>
        <a href="{{ route('karyawan.create') }}" class="btn btn-success">+ Tambah Karyawan</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Jabatan</th>
                <th>Tanggal Masuk</th>
                <th>Gaji</th>
                <th>Alamat</th>
                <th width="160px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($karyawan as $k)
            <tr>
                <td>{{ $k->name }}</td>
                <td>{{ $k->email }}</td>
                <td>{{ $k->role }}</td>
                <td>{{ $k->tanggal_masuk }}</td>
                <td>{{ number_format($k->gaji, 0, ',', '.') }}</td>
                <td>{{ $k->alamat }}</td>
                <td>
                    <a href="{{ route('karyawan.edit', $k->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('karyawan.destroy', $k->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>