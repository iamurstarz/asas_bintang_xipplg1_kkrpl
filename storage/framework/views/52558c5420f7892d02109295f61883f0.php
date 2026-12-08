<!-- Buat sturuktur html 5 -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('content'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <!-- bagian navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <!-- buat judul di navbar -->
            <a class="navbar-brand" href="/dashboard">Informasi Jurusan PPLG</a>

            <!-- dashboard, data guru, about di navbar -->
            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto">

                    <!-- dashboard -->
                    <li class="nav-item">
                        <a href="/dashboard" class="nav-link">Dashboard</a>
                    </li>

                    <!-- data guru -->
                    <li class="nav-item">
                        <a href="/data-guru" class="nav-link">Data Guru</a>
                    </li>

                    <!-- about -->
                    <li class="nav-item">
                        <a href="/about" class="nav-link">About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- TEMPAT MENAMPILKAN ISI SETIAP HALAMAN -->
    <?php echo $__env->yieldContent('content'); ?>

    <!-- Mengaktifkan fungsi Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\project-bintang-laravel13\resources\views/layouts/app.blade.php ENDPATH**/ ?>