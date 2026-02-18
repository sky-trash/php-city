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
        <h3>Регистрация</h3>
        <?php
                echo $_SESSION["error"];
                unset($_SESSION["error"]);
            ?>

        <form action="controllers/user/register.php" class="w-50" method="post">
            <div class="mb-3">
                <label class="form-label">ФИО</label>
                <input name="fio" type="text" class="form-control" placeholder="ФИО">
            </div>
            <div class="mb-3">
                <label class="form-label">Login</label>
                <input name="login" type="text" class="form-control" placeholder="login">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" placeholder="email">
            </div>
            <div class="mb-3">
                <label class="form-label">Пароль</label>
                <input name="password" type="password" class="form-control" placeholder="Пароль">
            </div>
            <div class="mb-3">
                <label class="form-label">Повторите пароль</label>
                <input name="repassword" type="password" class="form-control" placeholder="Повторите пароль">
            </div>

            <div class="mb-3 form-check">
                <input name="check" value="1" type="checkbox" class="form-check-input">
                <label class="form-check-label">согласие на обработку</label>
            </div>
            <input name="sub" type="submit" class="btn btn-primary" value="Регистрация">
        </form>
    </div>

</body>

</html>