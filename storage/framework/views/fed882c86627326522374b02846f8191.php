<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>

    <style>
        .nav{
            width: 100%;
            height: 53px;
            background-color: #a3b8b1;
            display: flex;
            align-item: center;
            justify-content: space-between;
            padding: 0 30px; 
        }

        .logo{
            display: flex;
            align-item: center;
            get: 35px;
            width: 55px;
            height: 45px;
        }

        .navli{
             display: flex;
             align-items: center;
             gap: 30px;
             list-style: none;
             margin-right: 23%;
        }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="logo">
            <img src="<?php echo e(asset('images/logorpl.jpeg')); ?>" alt="rpl">
            <h3>PPLG</h3>
        </div>

        <ul class="navli">
            <li>dashboard</li>
            <li>Data Guru</li>
            <li>About</li>
        </ul>
    </nav>

    <section>
        <div>
            <p>P. Taufik  H, S.Kom</p>
        </div>
    </section>
</body>
</html><?php /**PATH C:\Users\LaptopMSI-14\project-ASAS_putrikym_xipplg1_kkrpl-laravel13\resources\views/dataguru.blade.php ENDPATH**/ ?>