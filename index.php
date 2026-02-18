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
        <h3>Главная страница</h3>

        <div class="d-flex justify-content-center flex-wrap">
        <?php
        $userId = $_SESSION["user"]["id"];
        $query = "WHERE user_id = '$userId'";
        $sql = "SELECT * FROM applications $query LIMIT 4";
        $applications = mysqli_query($mysql, $sql);
        while ($applicationsData = mysqli_fetch_assoc($applications)) {

            $sql = "SELECT * FROM category WHERE id = '$applicationsData[category]'";
            $category = mysqli_query($mysql, $sql);
            $categoryData = mysqli_fetch_assoc($category);
                if ($applicationsData["satus"] == 2 || $applicationsData["satus"] == 3) {
            echo "
                        <div class='card mt-5 m-2' style='width: 18rem;'>
                        <img src='data_file/images/$applicationsData[photo]' class='card-img-top p-3' alt='...'>
                        <div class='card-body'>
                        <h6>Название</h6>
                        <p class='card-text'>$applicationsData[name]</p>
                        <h6>Категория</h6>
                        <p class='card-text'>$categoryData[category]</p>
                        <h6>Дата добовления</h6>
                        <p class='card-title'>$applicationsData[created_at]</p>
                        </div>
                        </div>
                ";
                }
        }
        ?>
        </div>
    </div>

</body>

</html>