<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="app.css">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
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
    height: 305px;
    background-color: #d8d8d8;
}

.about-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 0 0 45px;
    gap: 50px;
}

.profile {
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.profile-photo {
    width: 180px;
    height: 290px;
    background-color: #d9d9d9;
    border: 2px solid #009dff;
}

.biodata {
    width: 55%;
    background-color: #7d817e;
    border: 1px solid #444;
    padding: 10px;
}

.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 26px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    color: white;
    font-size: 12px;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    height: 31px;
    border: none;
    outline: none;
    border-radius: 7px;
    background-color: #a9bcb0;
    padding: 5px 10px;
    font-size: 13px;
}

@media (max-width: 768px) {

    .container {
        width: 96%;
        margin: 15px auto;
    }

    .navbar {
        padding: 0 15px;
    }

    .nav-menu {
        margin-right: 0;
        gap: 0;
    }

    .nav-menu a {
        padding: 12px 8px;
        font-size: 10px;
    }

    .about-section {
        flex-direction: column;
        padding: 10px;
        gap: 30px;
    }

    .profile,
    .biodata {
        width: 100%;
    }

    .profile-photo {
        width: 180px;
        height: 250px;
    }

    .main {
        padding: 30px 20px;
    }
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
<br>
<br>
     
        <main class="main">

            <h2 class="heading">About</h2>

            <div class="about-section">
                <div class="profile">
                    <div class="profile-photo">
                    </div>
                </div>

               
                <div class="biodata">

                    <div class="form-group">
                        <label>Nama :</label>
                        <input type="text">
                    </div>

                    <div class="form-group">
                        <label>Kelas :</label>
                        <input type="text">
                    </div>

                    <div class="form-group">
                        <label>Jurusan :</label>
                        <input type="text">
                    </div>

                    <div class="form-group">
                        <label>Nama Sekolah :</label>
                        <input type="text">
                    </div>

                    <div class="form-group">
                        <label>Hobi :</label>
                        <input type="text">
                    </div>

                </div>

            </div>

        </main>

    </div>
       

</body>
</html>
<?php /**PATH C:\Users\LaptopMSI-14\project-ASAS_putrikym_xipplg1_kkrpl-laravel13\resources\views/about.blade.php ENDPATH**/ ?>