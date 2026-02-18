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
    <div class="container mt-5">
        <h3>Личный кабинет</h3>
        <?php
        echo $_SESSION["success"];
        unset($_SESSION["success"]);
        ?>
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">ФИО</h5>
                <h6 class="card-title"><?= $_SESSION["user"]["FIO"] ?></h6>
                <h5 class="card-title">ЛОГИН</h5>
                <h6 class="card-title"><?= $_SESSION["user"]["login"] ?></h6>
                <a href="/request.php" class="btn btn-primary mt-2">Добавить заявку</a>
            </div>
        </div>
    </div>

</body>

</html>