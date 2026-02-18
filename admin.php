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
        <h3>Админ панель</h3>
        <form action="controllers/admin/category.php" class="w-50 mb-5" method="post">
            <div class="mb-3">
                <label class="form-label">Добавить катрегорию</label>
                <input name="categ" type="text" class="form-control" placeholder="Добавить катрегорию">
            </div>
            <input name="sub" type="submit" class="btn btn-primary" value="Добавить">
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Имя</th>
                    <th scope="col">Описание</th>
                    <th scope="col">Фото</th>
                    <th scope="col">Категория</th>
                    <th scope="col">Статус</th>
                    <th scope="col">Дата обновления</th>
                    <th scope="col">Дата изменения</th>
                    <th scope="col">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM applications";
                $applications = mysqli_query($mysql, $sql);
                while ($applicationsData = mysqli_fetch_assoc($applications)) {
                        if ($applicationsData["satus"] == 1) {
                    $sql = "SELECT * FROM category WHERE id = '$applicationsData[category]'";
                    $category = mysqli_query($mysql, $sql);
                    $categoryData = mysqli_fetch_assoc($category);
    
                    $sql = "SELECT * FROM status WHERE id = '$applicationsData[satus]'";
                    $status = mysqli_query($mysql, $sql);
                    $statusData = mysqli_fetch_assoc($status);
                echo "
                <tr>
                    <th>$applicationsData[id]</th>
                    <td>$applicationsData[name]</td>
                    <td>$applicationsData[description]</td>
                    <td><img src='data_file/images/$applicationsData[photo]' style='width:50px ;' alt=''></td>
                    <td>$categoryData[category]</td>
                    <td>$statusData[status]</td>
                    <td>$applicationsData[created_at]</td>
                    <td>$applicationsData[updated_at]</td>
                    <td>
                    <a href='approve.php?id=$applicationsData[id]'><button type='button' class='btn btn-primary'>Одобрить</button></a>
                    <a href='controllers/admin/reject.php?id=$applicationsData[id]'><button type='button' class='btn btn-danger mt-2'>Отклонить</button></a>
                    
                    
                    </td>
                    </tr>";
                }
            }
            ?>
            </tbody>
        
        </table>
    </div>

</body>

</html>