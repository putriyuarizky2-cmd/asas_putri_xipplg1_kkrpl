<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>
    <link rel="stylesheet" href="app.css">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        .data-guru {
    padding: 30px 40px;
}

.data-guru h2 {
    font-family: Georgia, serif;
    margin-bottom: 40px;
}

.card-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
    justify-items: center;
}

.card {
    width: 220px;
    text-align: center;
}

.foto {
    width: 220px;
    height: 125px;
    background-color: #d8d8d8;
    border: 1px solid #777;
    border-radius: 7px;
}

.nama {
    width: 90%;
    min-height: 53px;
    margin: -1px auto 0;
    padding: 8px;
    background-color: #d8d8d8;
    border-radius: 0 0 30px 30px;
    font-family: Arial, sans-serif;
    font-size: 14px;
    font-weight: bold;
}
    </style>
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
            <li><a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a></li>
        </ul>
    </nav>

   
    <section>

        <div>
            <section class="data-guru">

    <h2>Data Guru</h2>

    <div class="card-container">

        <div class="card">
            <div class="foto"></div>
            <div class="nama">
                P. Taufik H, S.Kom<br>
                Kaprog PPLG
            </div>
        </div>

        <div class="card">
            <div class="foto"></div>
            <div class="nama">
                P. Zul Hilmi, S.T<br>
                Kabeng PPLG
            </div>
        </div>

        <div class="card">
            <div class="foto"></div>
            <div class="nama">
                P. Andi M. P, S.Kom<br>
                Konsentrasi Keahlian
            </div>
        </div>

        <div class="card">
            <div class="foto"></div>
            <div class="nama">
                P. Adi Iasan, S.T<br>
                Konsentrasi Keahlian
            </div>
        </div>

        <div class="card">
            <div class="foto"></div>
            <div class="nama">
                P. Bintang A. W, S.T<br>
                Konsentrasi Keahlian
            </div>
        </div>

        <div class="card">
            <div class="foto"></div>
            <div class="nama">
                P. Deni M, S.T<br>
                Konsentrasi Keahlian
            </div>
        </div>
</section>
</body>
</html>
<?php /**PATH C:\Users\LaptopMSI-14\project-ASAS_putrikym_xipplg1_kkrpl-laravel13\resources\views/dataguru.blade.php ENDPATH**/ ?>