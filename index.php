<?php
$lapangan_data = [
    ["Lapangan Mini Soccer", 350000, "mini-soccer.jpg"],
    ["Lapangan Padel", 160000, "padel.jpg"],
    ["Lapangan Tenis", 200000, "tenis.jpg"]
];
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CITRA SPORT</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <!--NAVBAR-->
    <nav class="navbar navbar-expand-lg bg-success bg-gradient navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand  h1" href="#">CITRA SPORT</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <section class="hero">
        <h5 class="text-white">CITRA SPORT</h5>
        <h1 class="fw-bold text-white">Booking lapangan jadi lebih mudah</h1>
    </section>

    <!--DAFTAR HARGA-->
    <div class="container mt-5  ">
        <section id="produk">
            <h3 class="text-center">Daftar Lapangan</h3>
            <div class="row">
                <?php foreach ($lapangan_data as $indexarray => $nilai) { ?>
                    <div class="col-md-4">
                        <br><br>
                        <div class="product-card">
                            <img src="img/<?= $nilai[2] ?>" alt="<?= $nilai[2] ?>">
                            <h6 class="mt-2"><?= $nilai[0] ?></h6>
                            <p class="card-text"><strong>Rp<?= number_format($nilai[1], 0, ',', '.') ?></strong></p>
                            <a href="pesan.php?indexarray=<?= $indexarray ?>"
                                class="btn btn-success mt-2">
                                Pesan
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </div>

    <footer class="text-center py-2 border-top">
        <small>© 2026 CitraSport</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>