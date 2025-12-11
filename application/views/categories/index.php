
<body>
    <h1 class="text-center">ADMIN MODUL</h1>
    <div class="text-center">
        <a href="<?php echo site_url('categories/create'); ?>" class="btn btn-success">
            Létrehozás
        </a>
    </div>
    <div class="d-flex justify-content-evenly mx-4 align-items flex-wrap">
        <?php foreach ($categories as $category): ?>
            <div class="card mt-4" style="width: 18rem;">
                <div class="card-body">
                    <h3 class="card-title"><?php echo $category['name']; ?></h3>
                    <p class="card-text"><?php echo $category['description']; ?></p>
                </div>
                <div class="card-footer">
                        <button class="btn btn-secondary"><a class="link-dark link-underline link-underline-opacity-0" 
                        href="<?php echo site_url('products/category_products/') . $category['id']; ?>">Megnyitás</a></button><br>
                        <button class="btn btn-warning mt-3"><a class="link-dark link-underline link-underline-opacity-0" 
                        href="<?php echo site_url('categories/edit/') . $category['id']; ?>">
                            Szerkesztés</a></button>
                        <button class="btn btn-danger mt-3" onclick="confirm('Biztosan törlöd a kategórát?')"><a class="link-light link-underline link-underline-opacity-0"
                        href="<?php echo site_url('categories/delete/') . $category['id']; ?>">
                            Törlés</a></button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>