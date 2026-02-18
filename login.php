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
        <h3>Вход</h3>

        <?php
        echo $_SESSION["error"];
        unset($_SESSION["error"]);
        ?>

        <form action="controllers/user/login.php" class="w-50" method="post">
            <div class="mb-3">
                <label class="form-label">Login</label>
                <input name="login" type="text" class="form-control" placeholder="login">
            </div>
            <div class="mb-3">
                <label class="form-label">Пароль</label>
                <input name="password" type="password" class="form-control" placeholder="Пароль">
            </div>
            <input name="sub" type="submit" class="btn btn-primary" value="Вход">
        </form>
    </div>

</body>

</html>