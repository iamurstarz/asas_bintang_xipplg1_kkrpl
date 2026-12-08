<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Guru</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <!-- Memanggil layout utama -->
    
    <!-- Memulai isi halaman Data Guru -->
    <?php $__env->startSection('content'); ?>

    <div class="container mt-4">
        <!-- judul -->
        <h5 class="mb-4">Data Guru Jurusan PPLG</h5>

        <div class="row">
            <!-- guru 1 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru1.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Andi Moh Permadi, S.Kom</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Guru RPL</span>
                    </div>
                </div>
            </div>

            <!-- guru 2 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru2.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Bintang Anugrah Widhi, S.T</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Guru RPL</span>
                    </div>
                </div>
            </div>

        <!-- guru 3 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru3.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Suminar, S.Kom., M.Kom</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Guru RPL</span>
                    </div>
                </div>
            </div>

        <!-- guru 4 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru4.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Adi Lasan, S.T</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Guru RPL</span>
                    </div>
                </div>
            </div>

        <!-- guru 5 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru5.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Lisye Diana Inggrani, S.Kom</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Guru MP</span>
                    </div>
                </div>
            </div>

        <!-- guru 6 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru6.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Deni Maulana, S.T</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Guru RPL</span>
                    </div>
                </div>
            </div>

        <!-- guru 7 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru7.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Lorem Ipsum Dolor Sit Amet</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Lorem Ipsum</span>
                    </div>
                </div>
            </div>

        <!-- guru 8 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru8.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Lorem Ipsum Dolor Sit Amet</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Lorem Ipsum</span>
                    </div>
                </div>
            </div>

        <!-- guru 9 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru9.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Lorem Ipsum Dolor Sit Amet</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Lorem Ipsum</span>
                    </div>
                </div>
            </div>

        <!-- guru 10 -->
            <div class="col-md-3 mb-3">
                <div class="card text-center h-100">
                    <!-- untuk foto guru -->
                    <img src="<?php echo e(asset('images/guru10.png')); ?>" class="card-img-top img-fluid p-2">
                    <div class="card-body">
                        <!-- untuk nama guru -->
                        <p>Lorem Ipsum Dolor Sit Amet</p>
                        <!-- untuk mapel gurunya -->
                        <span class="badge bg-primary w-100">Lorem Ipsum</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Mengakhiri isi halaman Data Guru -->
<?php $__env->stopSection(); ?>
</body>
</html>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-bintang-laravel13\resources\views/portofolio/data-guru.blade.php ENDPATH**/ ?>