<?php
$con = mysqli_connect('MySQL-8.4', 'root', '', 'NewsBlog' );


if (!isset($_COOKIE['username'])) {
    header("Location: /index.php");
    exit();
}

$optionCategory = mysqli_fetch_all(mysqli_query($con, "Select * from Categories"), MYSQLI_ASSOC);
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
            <h1>Добавление новости</h1>
        <form action="server/PublicNews.php" method="POST" enctype="multipart/form-data"  style="width: 500px;" class="mt-3">
            <div class="mb-3">
    <label for="Image" class="form-label">Загрузить изображение</label>
    <input type="file" class="form-control" id="Image" name="Image">
  </div>
  <div class="mb-3">
    <label for="Title" class="form-label">Заголовок</label>
    <input type="text" class="form-control" id="Title" name="Title">
  </div>
  <div class="mb-3">
    <label for="content" class="form-label">Описание</label>
    <input type="text" class="form-control" id="content" name="content">
  </div>
   <div class="mb-3">
    <label for="Category" class="form-label">Категория</label>
    <select name="Category" class="form-control">
    <?php foreach ($optionCategory as $category) { ?>
    <option value="<?=$category['category_id']?>"><?=$category['name']?></option> 
   <?php } ?>
</select>
  </div>
  <button type="submit" class="btn btn-primary">Добавить новость</button>
</form>
</div>
</div>
   </main>
</body>
</html>