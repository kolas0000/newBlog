<?php
$con = mysqli_connect('MySQL-8.4', 'root', '', 'NewsBlog' );
$filter = isset($_POST['filter']) ? $_POST['filter']: false;

if($con){
    $sqlGetCatagory = "select * from Categories";
    $sqlGetNews = "select news_id, image, title, content, publish_date, Categories.name as category_name from News
    join Categories on News.category_id = Categories.category_id
    order by publish_date desc ";
    
$Categories = mysqli_fetch_all(mysqli_query($con, $sqlGetCatagory), MYSQLI_ASSOC);
$News = mysqli_fetch_all(mysqli_query($con, $sqlGetNews), MYSQLI_ASSOC);
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News</title>
     <link rel="stylesheet" href="/public/assets/css/bootstrap-grid.min.css">
    <link rel="stylesheet" href="/public/assets/css/bootstrap-reboot.min.css">
    <link rel="stylesheet" href="/public/assets/css/bootstrap-utilities.min.css">
    <link rel="stylesheet" href="/public/assets/css/bootstrap.min.css">
    <script src="/assets/js/bootstrap.bundle.min.js" async defer></script>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Новостной блог пингвины</a>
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
                            <a class="nav-link" href="index.php">Главная страница</a>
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
                 <?php }?>
                   
                </div>
            </div>
        </nav>
    </header>
    <main>
         <?php if (!empty($News)) { ?>
        <div class="d-flex justify-content-center" style="background-color: #ebebeb; ">
            <div class="d-flex justify-content-center" style="background-color: #ffffff; width: 900px; margin-top: 30px">
             <div class="d-flex flex-column">
                <div class="d-flex justify-content-between align-items-baseline" >
                 <h1 style="margin-top: 30px">Последние новости</h1>
                 <form action="" method="POST">
                <select class="form-control" id="filter" name="filter"> <?php foreach($Categories as $Category){ ?>
                   <option <?= ($filter && $filter == $Category['category_id']? "selected" : "") ?> value="<?=$Category['category_id']?>"><?=$Category['name']?></option>  
                 <?php   } ?>
                </select>
                 </form>
                 <a class="btn btn-primary" href="index.php">Сбросить фильтр</a>
                 </div>
     <?php foreach($News as $new) { ?>
    <div class="mt-3 d-flex justify-content-end" style="column-gap: 10px">
         <a class="btn btn-danger" href="/public/server/deleteNew.php?id=<?=$new['news_id']?>">Удалить</a>
     <a href="/public/EditNew.php?id=<?=$new['news_id']?>" class="btn btn-warning">Редактировать</a> </div> 
     <a style="text-decoration: none" href="new.php?id=<?=$new['news_id'] ?>">
     <div style="width: 800px; row-gap: 20px;" class="d-flex flex-column">
        <img style="width: 800px; height: 550px; margin-top: 10px;" src="<?=$new['image'] ?>">
        <h2 class="fs-2"><?=$new['title'] ?></h2>
        <p class="text-dark fs-4"><?=$new['content'] ?></p>
        <div class="d-flex justify-content-between"> <p class="text-secondary"  ><?=date('d.m.Y', strtotime($new['publish_date'])) ?></p> <span><?=$new['category_name']?></span></div>
</div>
</a>
    <?php } ?>
</div>
</div>
</div>
 <?php } ?>
    </main>

</body>
<script>
    const filter = document.getElementById('filter');

    filter.addEventListener('change', (e) => {
        filter.parentNode.submit();
    })
</script>
</html>