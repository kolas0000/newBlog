<?php
$con = mysqli_connect('localhost', 'root', '', 'NewsBlog' );


if (!isset($_COOKIE['username'])) {
    header("Location: /index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
            <div class="d-flex flex-column justify-content-start" style="width: 500px;">
            <h1>Изменение пароля</h1>
        <form action="server/UpdatePassword.php" method="POST" style="width: 500px;" class="mt-3">
            <div class="mb-3">
    <label for="OldPassword" class="form-label">Старый пароль</label>
    <input type="text" class="form-control" id="OldPassword" name="OldPassword">
  </div>
  <div class="mb-3">
    <label for="NewPassword" class="form-label">Новый пароль</label>
    <input type="text" class="form-control" id="NewPassword" name="NewPassword">
  </div>
  <button type="submit" class="btn btn-primary">Отправить</button>
</form>
</div>
</div>
   </main>
</body>
</html>