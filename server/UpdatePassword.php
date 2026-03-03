<?php
$con = mysqli_connect('localhost', 'root', '', 'NewsBlog' );

if (!isset($_COOKIE['username'])) {
    header("Location: /index.php");
    exit();
}

$OldPassword = $_POST['OldPassword'];
$NewPassword = $_POST['NewPassword'];
$user = $_COOKIE['username'];

$GetOldPasswordAndId = mysqli_fetch_assoc(mysqli_query($con, "select password, user_id from Users where username = '$user'"));
$getoldpassword = $GetOldPasswordAndId['password'];
$getIdUser = $GetOldPasswordAndId['user_id'];


if($OldPassword == $getoldpassword) {
    mysqli_query($con, "update users set password = '$NewPassword' where user_id = $getIdUser");
    header("Location: /Home.php");
    exit();
} else {?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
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
                            <a class="nav-link" href="/Home.php">Личный кабинет</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="CreateNews.php">Создать новость</a>
                        </li>
                </ul>
               
                   
                </div>
            </div>
        </nav>
    </header>
    <main>
        
        <div class="d-flex justify-content-center mt-5">
            <div class="d-flex flex-column justify-content-start" style="width: 700px;">
            <h1>Старый пароль веден неверно!</h1>
            <a class="btn btn-primary"  style="width: 100px;" href="/Editpassword.php">Назад</a>
</div>
</div>
    </main>
</body>

</html>
 

<?php } ?>


