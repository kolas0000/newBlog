<?php
$con = mysqli_connect('localhost', 'root', '', 'NewsBlog' );
date_default_timezone_set('Asia/Yekaterinburg');

$dateComment = date('Y-m-d h:i');
$textComment = $_POST['textComment'];
$news_id = $_POST['ID_news'];
$getLoginUser = $_COOKIE['username'];
$GetIdUser = mysqli_fetch_assoc(mysqli_query($con, "select user_id from Users where username = '$getLoginUser'"));
$idUser = $GetIdUser['user_id'];



$result = mysqli_query($con, "insert into Comments(news_id, user_id, comment_text, comment_date)
values ($news_id, $idUser, '$textComment', '$dateComment')"
);

header("Location: ../new.php?id=$news_id");
exit();

 ?>