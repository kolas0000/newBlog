<?php
$con = mysqli_connect('MySQL-8.4', 'root', '', 'NewsBlog' );

$id = $_GET['id'];

$idComment = !empty($_GET['idComment'])?$_GET['idComment']: false ;

if($idComment){
mysqli_query($con, "delete from Comments where comment_id = $idComment");
}

$sqlGetNews = mysqli_query($con,"select news_id, image, title, content, category_id, publish_date from News where news_id = $id");
$sqlGetComment = mysqli_fetch_all(mysqli_query($con, "select * from Comments where news_id = $id"), MYSQLI_ASSOC);     

$New = mysqli_fetch_assoc($sqlGetNews);

$sqlGetComment = mysqli_fetch_all(mysqli_query($con, "select news_id, Users.username, comment_text, comment_date, comment_id from Comments join Users on Comments.user_id = Users.user_id where news_id = $id;"), MYSQLI_ASSOC);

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
         <?php if (!empty($New)) { ?>
       <div class="d-flex justify-content-center" style="background-color: #ebebeb; ">
            <div class="d-flex justify-content-center" style="background-color: #ffffff; width: 900px; margin-top: 30px">
             <div class="d-flex flex-column align-items-center ">
                <div class="d-flex justify-content-start align-items-center" style=" width:800px;">
                 <h1 class="text-center" style="margin-top: 10px">Подробности</h1>
                 
                 </div>
     <div style="width: 800px; row-gap: 20px; " class="d-flex flex-column">
        <img style="width: 800px; height: 550px; margin-top: 30px;" src="<?=$New['image'] ?>">
        <h2 class="fs-2"><?=$New['title'] ?></h2>
        <p class="text-dark fs-4"><?=$New['content'] ?></p>
      <div class="d-flex justify-content-between align-items-baseline">  <p class="text-secondary"><?=date('d.m.Y', strtotime($New['publish_date'])) ?></p></div>
      <?php if (!empty($_COOKIE)){ ?>
      <div>
      <form action="server/getComment.php" method="POST">
        <div class="d-flex justify-content-between"> 
        <input type="hidden" value="<?=$id?>" name="ID_news">
        <textarea class="form-control" style="width: 92%" placeholder="Оставить комментарий..." name="textComment" required></textarea>
        <button style="border: none; background-color: white;"><img style="width: 40px; height: 40px;" src="server/photo/send_120237.svg"></button>
     </div>
      </form>
      </div>
    <?php  } ?>
    <?php foreach($sqlGetComment as $comment) { ?>
     <div class="border-bottom">
       <p style="font-size: 17px; font-weight: 700;"><?= $comment['username']?> </p>
       <p><?= $comment['comment_text'] ?></p>
       <div class="d-flex flex-direction-row justify-content-between align-items-baseline"> <p class="text-secondary"><?=date('d.m.Y', strtotime($comment['comment_date']))?> в <?=date('H:i', strtotime($comment['comment_date']))?> </p>
        <?php if($_COOKIE['role']=='admin'){?> 
        <a href="/public/new.php?idComment=<?=$comment['comment_id']?>&id=<?=$id?>"><img style="width:30px;" src="/public/server/photo/icons8-Delete.svg"></a> 
        <?php } else if ($_COOKIE['username'] == $comment['username']) { ?>
          <a href="/public/new.php?idComment=<?=$comment['comment_id']?>&id=<?=$id?>"><img style="width:30px;" src="/public/server/photo/icons8-Delete.svg"></a> 
          <?php } ?>
    </div>
</div>
<?php }  ?>

</div>
</div>
</div>
</div>
 <?php } ?>
    </main>

</body>
</html>
