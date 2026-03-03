<?php
$con = mysqli_connect('MySQL-8.4', 'root', '', 'NewsBlog' );
$login = $_POST['login'];
$password = $_POST['password'];




if (mysqli_num_rows(mysqli_query($con, "SELECT username, role FROM Users WHERE username = '$login' and password = '$password';")) == 1) {
   $roleArr = mysqli_fetch_assoc(mysqli_query($con, "select role from users where username = '$login'"));
   $role = $roleArr['role']; 
  setcookie("username", $login, time() + 84600 * 7, "/");
  setcookie("role", $role, time() + 84600 * 7, "/");
  
   header("Location: ../index.php");
   exit();
} else { ?>
    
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
                    <?php if(!isset($_COOKIE["username"])){ ?>
 <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="auth.php">Авторизация</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/registation.php">Регистрация</a>
                        </li>
                        </ul>
                  <?php    } else { ?>
                  <div class="collapse navbar-collapse">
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
                 <?php }?>
                   
                </div>
            </div>
        </nav>
    </header>
    <main>
        
        <div class="d-flex justify-content-center mt-5">
            <div class="d-flex flex-column justify-content-start" style="width: 500px;">
            <h1>Логин/Пароль неверный</h1>
            <a class="btn btn-primary" href="/auth.php">Назад</a>

</div>
</div>
    </main>
</body>

</html>
<?php } ?>
