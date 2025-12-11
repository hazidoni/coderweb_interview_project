<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="d-flex mt-4 justify-content-evenly align-items flex-wrap">
        <div class="card shadow-lg mb-3" style="width: 75rem;">
                <h3 class="text-center card-header">Termékek</h3>
            <table class="table table-hover table-bordered align-middle">
                <thead>
                        <tr class="text-center">
                            <th scope="col"></th>
                            <th scope="col" style="width: 10rem;">Termék neve</th>
                            <th scope="col">Leírás</th>
                            <th scope="col">Kategória</th>
                            <th scope="col">Ár</th>
                        </tr>
                </thead>
                <tbody class="table-group-divider text-center">
                    <?php foreach($results as $product): ?>
                        <tr>
                        <th scope="row"><img src="<?php echo base_url('./uploads/') . $product['image_path']; ?>" class="img-thumbnail"
                        style="width: 200px; max-height: 150px;"></th>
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
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                    <?php echo $links; ?>
            </table>
        </div>
    </div>
</body>
</html>