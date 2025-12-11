<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 class="my-4 text-center">Üdvözöljük</h1>
    <div class="d-flex justify-content-center">
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-dark shadow-lg mx-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                Kategóriák</button>
            <ul class="dropdown-menu">
                <?php foreach($header_categories as $category): ?>
                   <li><a class="dropdown-item" href="<?php echo site_url('user/products_category/').$category['id']; ?>">
                    <?php echo $category['name']; ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <button class="btn btn-dark shadow-lg mx-2 " href="<?php echo site_url('user/products') ?>">
        <a href="<?php echo site_url('user/products') ?>" class="link-light link-underline link-underline-opacity-0">
        Termékek</a></button>
    </div>
</body>
</html>