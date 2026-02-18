<?php
require_once __DIR__ . "/../controllers/connect.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="../assets/bootstrap-5.0.2-dist/css/bootstrap.css" rel="stylesheet">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> -->
</head>
<script src="../assets/bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script> -->

<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-success-subtle">
            <div class="container-fluid">
                <a class="navbar-brand" href="/">Город</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item ">
                            <a class="nav-link active " aria-current="page" href="/">Главная</a>
                        </li>
                        <?php
                        if ($_SESSION["user"]) {
                            echo "
                                <li class='nav-item'>
                                    <a class='nav-link active' aria-current='page' href='/cabinet.php'>Личный кабинет</a>
                                </li>
                                <li class='nav-item'>
                                    <a class='nav-link active' aria-current='page' href='/request.php'>Добавить заявку</a>
                                </li>
                                <li class='nav-item'>
                                    <a class='nav-link active' aria-current='page' href='/applications.php'>Заявки</a>
                                </li>
                            ";
                            if ($_SESSION["user"]["role"] == 2) {
                                echo "
                                    <li class='nav-item'>
                                        <a class='nav-link active' aria-current='page' href='/admin.php'>Админ панель</a>
                                    </li>
                                ";
                            }
                            echo "
                                <li class='nav-item'>
                                    <a class='nav-link active' aria-current='page' href='/controllers/user/exit.php'>Выход</a>
                                </li>
                            ";
                        } else {
                            echo "
                                <li class='nav-item'>
                                    <a class='nav-link active' aria-current='page' href='/login.php'>Вход</a>
                                </li>
                                <li class='nav-item'>
                                    <a class='nav-link active' aria-current='page' href='/register.php'>Регистрация</a>
                                </li>
                            ";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</body>

</html>