<?php
$con = mysqli_connect('localhost', 'root', '', 'NewsBlog' );
$login = $_POST['login'];
$email = $_POST['email'];
$password = $_POST['password'];

if (mysqli_num_rows(mysqli_query($con, "SELECT username FROM Users WHERE username = '$login' OR email = '$email';")) == 0) {
  $sql = "insert into Users(username, email, password)
    values ('$login', '$email', '$password')";
    $result = mysqli_query($con, $sql);
    if($result) header("Location: /auth.php");
} else {
    echo "Данный логин/email уже заняты!";
    ?><a href="../registation.php">Назад</a><?php
}
?>