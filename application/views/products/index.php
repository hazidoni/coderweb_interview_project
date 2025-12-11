
    <div class="d-flex mt-4 justify-content-evenly align-items flex-wrap">
        <div class="card shadow-lg mb-3" style="width: 75rem;">
            <div class="card-header d-flex flex-row justify-content-between">
                <h3>Termékek</h3>
                <a href="<?php echo site_url('products/create'); ?>" class="btn btn-primary">Új termék létrehozása</a>
                <button class="btn btn-success"><a href="<?php echo site_url("/products/export_csv") ?>" class="link-light link-underline-opacity-0">
                Export</a></button>
            </div>
            <table class="table table-hover table-bordered align-middle">
                <thead>
                        <tr class="text-center">
                            <th scope="col"></th>
                            <th scope="col" style="width: 10rem;">Termék neve</th>
                            <th scope="col">Leírás</th>
                            <th scope="col">Kategória</th>
                            <th scope="col">Ár</th>
                            <th scope="col">Műveletek</th>
                        </tr>
                </thead>
                <tbody class="table-group-divider text-center">
                    <?php foreach($results as $product): ?>
                        <tr>
                        <th scope="row"><img src="<?php echo base_url('./uploads/') . $product['image_path']; ?>" class="img-thumbnail"
                        style="width: 200px;"></th>
                        <td><?php echo $product['name'] ?></td>
                        <td><?php echo $product['description']; ?></td>
                        <td>
                            <div class="flex-wrap">
                                <?php foreach($categories[$product['id']] as $category): ?>
                                    <span class="badge bg-secondary text-light mb-2 mx-auto">
                                        <?php echo $category['name']; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </td>
                        <td><?php echo $product['price'] ?> Ft</td>
                        <td>
                            <div class="flex-wrap text-center">
                            <button class="btn btn-warning my-2"><a class="link-dark link-underline link-underline-opacity-0" 
                                href="<?php echo site_url('products/edit/' . $product['id'] . '?redirect_to=/products'); ?>">
                                    Szerkesztés</a></button>
                            <button class="btn btn-danger " onclick="confirm('Biztosan törlöd a terméket?')"><a class="link-light link-underline link-underline-opacity-0"
                                href="<?php echo site_url('products/delete/') . $product['id']; ?>">
                                    Törlés</a></button>
                            </div>
                        </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <?php echo $links; ?>
            </table>
        </div>
    </div>
</body>
</html>