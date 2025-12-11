<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Házi Donát Zsolt - CoderWeb Interjú feladat</title>
</head>
<body>
<nav class="navbar sticky-top navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo site_url('../index.php')?>">Home</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo site_url('user/products') ?>">Termékek</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Kategóriák
                    </a>
                    <ul class="dropdown-menu">
                        <?php foreach($header_categories as $category): ?>
                        <li><a class="dropdown-item" href="<?php echo site_url('/user/products_category/' . $category['id']) ?>">
                            <?php echo $category['name'] ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>
            <span class="ms-auto btn btn-danger">
                <a class="nav-link" href="<?php echo site_url('categories/index') ?>">
                ADMIN</a>
            <span>
        </div>
    </div>
</nav>
