<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <!-- memanggil file layout yang digunakan -->
    
    <!-- mengirimkan string dashboard ke variable title -->
    <?php $__env->startSection('title', 'Dashboard'); ?>
    <!-- isi konten yang disesuaikan kebutuhan -->
    <?php $__env->startSection('content'); ?>

    <h1>Selamat Datang, <?php echo e(auth()->user()->name); ?>!</h1>
    <p>Email Anda: <?php echo e(auth()->user()->email); ?></p>
    <p>Anda berhasil masuk ke sistem menggunakan akun dari seeder.</p>
    <form method="POST" action="<?php echo e(route('logout')); ?>">
        <?php echo csrf_field(); ?>
        <button class="btn btn-primary" type="submit">Logout</button>
    </form>
</body>
</html>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-bintang-laravel13\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>