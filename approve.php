<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    require_once "views/header.php";
    $id = $_GET["id"];
    ?>
    <div class="container mt-2">
        <h3>Одобрить зааявку</h3>
        <form action="controllers/admin/photo.php" class="w-50" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?=$id?>">
            <div class="mb-3">
                <label class="form-label">Фото</label>
                <input name="photo" type="file" class="form-control" >
            </div>

            <input name="sub" type="submit" class="btn btn-primary" value="Одобрить">
        </form>
    </div>
    </div>



</body>

</html>