<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategória szerkesztése</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex justify-content-center">
        <div class="card mt-4 mx-2" style="width: 35rem;">
            <div class="card-body">
            <h2 class="card-title text-center">Kategória szerkesztése</h2>
            </div>
            <?php echo validation_errors(); ?>

            <?php echo form_open('categories/edit/' . $category['id']); ?>
            <div class="mb-3 mx-2">
                <label for='name' class="form-label">Név</label>
                <input type="text" name="name" class="form-control" value="<?php echo $category['name'] ?>"/><br/>
            </div>
            <div class="mb-3 mx-2">
                <label for="description" class="form-label">Leírás</label>
                <textarea name="description" class="form-control"><?php echo $category['description'] ?></textarea><br/>
            </div>
            <div class="mb-3 text-center">
                <input type="submit" name="submit" value="Kategória szerkesztése" class="btn btn-primary"/><br>
                <button class="btn btn-danger text-center my-2"><a class="link-light link-underline link-underline-opacity-0 " 
                href="<?php echo site_url('/categories/index')?>">
                    Mégse
                </a></button>
            </div>
            </form>
        </div>
    </div>
</body>
</html>