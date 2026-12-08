<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Memanggil layout utama -->
    @extends('layouts.app')
    <!-- Memulai isi halaman Dashboard -->
    @section('content')

    <div class="container mt-5">
        <!-- untuk memposisikan informasi jurusan dan logo -->
        <div class="row align-items-center">
        <div class="col-md-7">
            <!-- judul -->
            <h2 class="fw-bold">Selamat Datang di Website Informasi Jurusan PPLG</h2>
            <!-- penjelasan pplg -->
            <p class="mt-4">PPLG adalah singkatan dari Pengembangan Perangkat Lunak dan Gim, yaitu jurusan di
                Sekolah Menengah Kejuruan (SMK) yang sebelumnya dikenal sebagai Rekayasa Perangkat Lunak (RPL).

                Jurusan ini berfokus pada perancangan, pembuatan, pengujian, dan pemeliharaan software, aplikasi,
                situs web, serta gim.
            </p>

            <div class="d-flex gap-2 align-items-center">
            <!-- button ke dashboard -->
            <a href="/data-guru" class="btn btn-dark">Data Guru</a>

            <!-- button ke data guru -->
            <a href="/about" class="btn btn-dark">About</a>

            <!-- button ke logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
            </div>

        </div>

        <!-- gambar logo -->
        <div class="col-md-5 text-center mt-4"><img src="{{ asset('images/pplg.png') }}" class="img-fluid" width="300" alt="Foto Pembuat Website">
        </div>
    </div>
</div>

<!-- Mengakhiri isi halaman Dashboard -->
@endsection
</body>
</html>
