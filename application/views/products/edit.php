<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termék szerkesztése</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex justify-content-center">
        <div class="card mt-4 mx-2" style="width: 35rem;">
            <div class="card-body">
            <h2 class="card-title text-center">Termék szerkesztése</h2>
            </div>
            <?php echo validation_errors(); ?>

            <?php echo form_open_multipart('products/edit/' . $product['id']); ?>
            <div class="mb-3 mx-2">
                <label for='name' class="form-label">Név</label>
                <input type="text" name="name" class="form-control" value="<?php echo $product['name'] ?>"/><br/>
            </div>
            <div class="mb-3 mx-2">
                <label for="description" class="form-label">Leírás</label>
                <textarea name="description" class="form-control"><?php echo $product['description'] ?></textarea><br/>
            </div>
            <div class="mb-3 mx-2">
                <label for="price" class="form-label">Ár</label>
                <input type="number" name="price" class="form-control" value="<?php echo $product['price'] ?>"><br/>
            </div>
            <div class="mb-3 mx-2">
                <label for="image_path" class="form-label">Kép feltöltés</label>
                <input type="file" id="image_path" name="image_path" class="form-control">
            </div>
            <div class="mb-3 mx-2 form-check form-switch">
                <input type="checkbox" name="is_active" class="form-check-input" id="flexSwitchCheckChecked" 
                <?php if($product['is_active']):?>checked<?php endif; ?>>
                <label for="is_active" class="form-check-label" for="flexSwitchCheckChecked">Aktív</label>
            </div>
                <?php foreach($categories as $category): ?>
                    <div class="mb-2 mx-2 form-check">
                        <input type="checkbox" name="categories[]" class="form-check-input" value="<?php echo $category['id'] ?>"
                        <?php if(in_array($category['id'], $selected_categories)): ?>
                            checked <?php endif; ?>>
                        <label for="categories[]" class="form-check-label">
                            <?php echo $category['name']; ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            <div class="mb-3 text-center">
                <input type="submit" name="submit" value="Termék szerkesztése" class="btn btn-primary"/><br>
            </div>
            <input type="hidden" name="redirect_to" value="<?php echo $redirect_to ?>">
            </form>
            <button class="btn btn-danger my-2 mx-auto" style="width: 8rem;"><a class="link-light link-underline link-underline-opacity-0" 
                href="<?php echo site_url('../index.php/') . $redirect_to?>">
                    Mégse
            </a></button>
        </div>
    </div>
</body>
</html>