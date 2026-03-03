<?php
$con = mysqli_connect('localhost', 'root', '', 'NewsBlog' );

if (!isset($_COOKIE['username'])) {
    header("Location: /index.php");
    exit();
}


$NewEmail = $_POST['NewEmail'];
$user = $_COOKIE['username'];

$GetOldPasswordAndId = mysqli_fetch_assoc(mysqli_query($con, "select email from Users where username = '$user'"));


    mysqli_query($con, "update users set email = '$NewEmail' where username = '$user'");
    header("Location: ../Home.php");
    exit();

?>