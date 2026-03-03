<?php
$con = mysqli_connect('MySQL-8.4', 'root', '', 'NewsBlog' );
$username = $_COOKIE['username'];
$resultUser = mysqli_fetch_assoc(mysqli_query($con, "select username, email from Users where username = '$username'"));

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News</title>
    <link rel="stylesheet" href="/assets/css/bootstrap-grid.min.css">
    <link rel="stylesheet" href="/assets/css/bootstrap-reboot.min.css">
    <link rel="stylesheet" href="/assets/css/bootstrap-utilities.min.css">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <script src="/assets/js/bootstrap.bundle.min.js" async defer></script>
</head>

<body>
     <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Новостнгой блог пингвины</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
 <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="/server/logout.php">Выйти</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Главная страница</a>
                        </li>
                         <?php if($_COOKIE["role"]== "admin"){ ?>
                        <li class="nav-item">
                            <a class="nav-link" href="CreateNews.php">Создать новость</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Admin.php">Панель Админа</a>
                        </li>
                       <?php } ?>
                </ul>
               
                   
                </div>
            </div>
        </nav>
    </header>
    <main>
        <div class="d-flex justify-content-center mt-5">
            <div class="d-flex flex-column justify-content-start" style="width: 400px;">
            <p style="font-size:20px">Никнейм: <?=$resultUser['username']?></p>
            <p style="font-size:20px; justify-content: space-between; " class="d-flex" >Почта: <?=$resultUser['email']?><a href="EditEmail.php"><img style="width: 25px; height: 25px;" src="server/photo/edit_icon_128873.svg"></a></p>
            <a class="btn btn-primary" href="Editpassword.php">Изменить пароль</a>
        </div>
</div>
    </main>
</body>

</html>