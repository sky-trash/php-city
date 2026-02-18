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
        <h3>Заявки</h3>

        <div class="d-flex justify-content-center flex-wrap">
            <?php
            $userId = $_SESSION["user"]["id"];
            $sql = "SELECT * FROM applications WHERE user_id = '$userId'";
            $applications = mysqli_query($mysql, $sql);
            while ($applicationsData = mysqli_fetch_assoc($applications)) {

                $sql = "SELECT * FROM category WHERE id = '$applicationsData[category]'";
                $category = mysqli_query($mysql, $sql);
                $categoryData = mysqli_fetch_assoc($category);

                $sql = "SELECT * FROM status WHERE id = '$applicationsData[satus]'";
                $status = mysqli_query($mysql, $sql);
                $statusData = mysqli_fetch_assoc($status);

                echo "
                        <div class='card mt-5 m-2' style='width: 18rem;'>
                        <img src='data_file/images/$applicationsData[photo]' class='card-img-top p-3' alt='...'>
                        <div class='card-body'>
                        <h6>Название</h6>
                        <p class='card-text'>$applicationsData[name]</p>
                        <h6>Описание</h6>
                        <p class='card-text'>$applicationsData[description]</p>
                        <h6>Категория</h6>
                        <p class='card-text'>$categoryData[category]</p>
                        <h6>Дата добовления</h6>
                        <p class='card-title'>$applicationsData[created_at]</>
                        <h6>Статус</h6>
                <p class='card-text'>$statusData[status]</p>
                ";
                if ($applicationsData["satus"] == 1) {
                    echo "
                <a href='controllers/request/delete.php?id=$applicationsData[id]'><button type='button' class='btn btn-danger'>Удалить</button></a>

                ";
                }
                echo "                </div>
            </div>";
            }
            ?>
        </div>
    </div>

</body>

</html>