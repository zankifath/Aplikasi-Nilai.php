<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Nilai</title>
    <link rel="shortcut icon" href="img/tkj-33.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href=".">
                <img src="img/tkj-33.png" alt="Logo TKJ 33" class="d-inline-block alig-text-top" height="55">
                <strong>TKJ-33</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href=".">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?m=profil">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?m=jurusan">Jurusan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?m=siswa">Siswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?m=matadiklat">Mata Diklat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?m=guru">Guru</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid mt-2 mb-4">
        <?php
        $module = (isset($_GET['m'])) ? $_GET['m'] : 'home';
        switch ($module) {
            case 'home':
            default:
                include "home.php";
                break;
            case 'profil':
                include "profil.php";
                break;
            case 'jurusan':
                include "jurusan/index.php";
                break;
            case 'siswa':
                include "siswa/index.php";
                break;
            case 'matadiklat':
                include "matadiklat/index.php";
                break;
            case 'guru':
                include "guru/index.php";
                break;
        }
        ?>
    </div>
    <div class="fixed-bottom">
        <div class="card">
            <div class="card-body">
                <div class="float-end text-right">
                    <b>Aplikasi Nilai</b> Versi 0.0.2 by<a href="http://192.168.3.103/33/Liverpool/" target="_blank"
                        rel="noopener noreferrer"> Hamzah</a>
                </div>
                &copy; 2025-<?= date(format: 'Y') ?> <b><a href="https://rumahgemilang.com/" target="_blank"
                        rel="noopener noreferrer">RGI</a></b>
            </div>
        </div>









        <script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script>

</body>

</html>