<?php
$con = mysqli_connect('MySQL-8.4', 'root', '', 'NewsBlog' );

$id = $_GET['id'];

mysqli_query($con, "delete from News where news_id = $id");

header('Location: ../admin.php');
exit();
?>