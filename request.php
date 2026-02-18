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
    ?>
    <div class="container mt-2">
        <h3>Добавить заявку</h3>
        <?php
                echo $_SESSION["error"];
                unset($_SESSION["error"]);
                echo $_SESSION["success"];
                unset($_SESSION["success"]);
            ?>
        <form action="controllers/request/request.php" class="w-50" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Название</label>
                <input name="name" type="text" class="form-control" placeholder="Название">
            </div>
            <div class="mb-3">
                <label class="form-label">Опсиание</label>
                <textarea name="desctiption" class="form-control" placeholder="Опсиание"></textarea>
            </div>

            <div class="mb-3">
            <label class="form-label">Категория</label>
                <select name="category" class="form-select">
                    <option selected disabled>Категория</option>
                    <?php
                    $sql = "SELECT * FROM category";
                    $category = mysqli_query($mysql, $sql);
                    while ($categoryData = mysqli_fetch_assoc($category)) {
                    echo "<option value='$categoryData[id]'>$categoryData[category]</option>";
                    }
                    ?>

                    <option value="3">Three</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Фото</label>
                <input name="photo" type="file" class="form-control" >
            </div>

            <input name="sub" type="submit" class="btn btn-primary" value="Добавить">
        </form>
    </div>
    </div>



</body>

</html>