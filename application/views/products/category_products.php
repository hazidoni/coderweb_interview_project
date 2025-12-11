<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Termékek - Kategóriánként</title>
</head>
<body>
    <h1 class="text-center mt-2 mb-3"><?php echo $category['name'] ?></h1>
    <p class="text-center mb-4"><a class="link-underline link-underline-opacity-0" href="<?php echo site_url('/categories/index') ?>" >
        Vissza a kategóriákhoz</a></p>

    <?php echo $links ?>
    <div class="mt-5 text-right">
        <?php foreach($results as $product): ?>
            <div class="card shadow-lg mb-3 mx-auto" style="width: 35rem;">
                <div class="row g-0">
                    <div class="col-md-8">
                        <div class="card-body">
                            <h3 class="card-title"><?php echo $product['name']; ?></h3>
                            <p class="card-text"><?php echo $product['description']; ?></p>
                        </div>
                        <div class="card-footer">
                            <p style="font-weight: bold;"><?php echo $product['price']; ?> HUF</p>
                        </div>
                        <div class="flex-wrap text-center">
                            <button class="btn btn-warning my-2"><a class="link-dark link-underline link-underline-opacity-0" 
                                href="<?php echo site_url('products/edit/' . $product['id'] . '?redirect_to=/products/category_products/'. $category['id']); ?>">
                                    Szerkesztés</a></button>
                            <button class="btn btn-danger " onclick="confirm('Biztosan törlöd a terméket?')">
                                <a class="link-light link-underline link-underline-opacity-0"
                                href="<?php echo site_url('products/delete/') . $product['id']; ?>">
                                    Törlés</a></button>
                        </div>
                    </div>
                    <div class="col-md-4 my-auto" style="width: 10rem;">
                        <img src="<?php echo base_url('./uploads/') . $product['image_path']; ?>" class="img-fluid rounded shadow-lg">
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>