<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PPLG</title>
    <link rel="stylesheet" href="app.css">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>

   
    <nav class="navbar">
        <div class="logo">
            <img src="<?php echo e(asset('images/logorpl.jpeg')); ?>" alt="Logo PPLG">
            <h3>PPLG</h3>
        </div>

        <ul class="nav-menu">
            <li><a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Dashboard</a></li>
            <li><a href="<?php echo e(route('dataguru')); ?>" class="<?php echo e(request()->routeIs('dataguru') ? 'active' : ''); ?>">Data Guru</a></li>
            <li><a href="<?php echo e(route('dataguru')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a></li>
        </ul>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-text">
            <h3>PPLG (Pengembangan Perangkat Lunak dan Gim)</h3>

            <p>
                yang mempelajari pembuatan, pengelolaan,
                pengujian, dan pemeliharaan perangkat lunak
                (<i>software</i>), aplikasi, situs web, serta gim.
            </p>
        </div>

        <div class="hero-image">
            <img src="<?php echo e(asset('images/koding.jpg')); ?>" alt="Belajar Coding">
        </div>

    </section>

    <!-- GALLERY -->
    <section class="gallery">

        <div class="gallery-card card-one">
            <img src="<?php echo e(asset('images/koding.jpg')); ?>" alt="Coding">
        </div>

        <div class="gallery-card card-two">
            <img src="<?php echo e(asset('images/koding.jpg')); ?>" alt="Coding">
        </div>

        <div class="gallery-card card-three">
            <img src="<?php echo e(asset('images/koding.jpg')); ?>" alt="Coding">
        </div>

    </section>

</body>
</html>
<?php /**PATH C:\Users\LaptopMSI-14\project-ASAS_putrikym_xipplg1_kkrpl-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>