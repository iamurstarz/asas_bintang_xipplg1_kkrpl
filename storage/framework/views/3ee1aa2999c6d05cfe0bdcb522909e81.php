<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>About</title>
</head>
<body>
    <!-- Memanggil layout utama -->
    
    <!-- Memulai isi halaman About -->
    <?php $__env->startSection('content'); ?>

    <div class="container mt-5">
        <!-- judul -->
        <h5 class="mb-4">Tentang Pembuat Web</h5>

        <!-- untuk memposisikan foto dan informasi pembuat -->
        <div class="row align-items-center">
            <!-- untuk foto pembuat web -->
            <div class="col-md-5 text-center mb-4">
                <img src="<?php echo e(asset('images/profil.png')); ?>" class="img-fluid" width="300" alt="Foto Pembuat Website">
            </div>

        <!-- informasi pembuat web -->
        <div class="col-md-7">
            <h5 class="fw-bold">Halo! Website ini dibuat oleh Bintang Anastasya Putri, siswi kelas XI jurusan PPLG di SMK Negeri 4 Tasikmalaya.</h5>

            <!-- kontak pembuat web -->
            <p class="mt-3">
                Jika ada pertanyaan, saran, atau ingin berdiskusi lebih lanjut, silakan hubungi saya melalui:</p>
                <ul>
                    <!-- email pembuat web -->
                    <li>
                        <b>Email:</b>
                        <a href="mailto:bintanganastasyaputri12@gmail.com">bintanganastasyaputri12@gmail.com</a>
                    </li>

                    <!-- Instagram pembuat -->
                    <li>
                        <b>Instagram:</b>
                        <a href="https://instagram.com/iamurstarz">@iamurstarz</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- footer -->
<footer class="bg-dark text-white text-center p-4 mt-5">
    <h5>Thank You!</h5>
    <!-- Informasi pembuat dan hak cipta -->
    <small>Dikembangkan oleh Bintang Anastasya Putri Kelas XI PPLG 1, SMKN 4 Tasikmalaya.
        <br>
        © 2026 Hak Cipta Dilindungi. | Hubungi: bintanganastasyaputri12@gmail.com atau @iamurstarz
    </small>
</footer>

<!-- untuk mengakhiri isi halaman About -->
<?php $__env->stopSection(); ?>

</body>
</html>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-bintang-laravel13\resources\views/portofolio/about.blade.php ENDPATH**/ ?>