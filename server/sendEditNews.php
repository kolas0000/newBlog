<?php
$con = mysqli_connect('MySQL-8.4', 'root', '', 'NewsBlog' );

$id= $_POST['id'];

if (!empty($_FILES['Image']['tmp_name'])) {
    $tmp_file = $_FILES['Image']['tmp_name'];
$new_pathFile = "../Image/".$_FILES['Image']['name'];
move_uploaded_file($tmp_file, $new_pathFile);
$new_PathBd = "Image/".$_FILES['Image']['name'];
} else {
    $new_PathBdArr = mysqli_fetch_assoc(mysqli_query($con, "select image from News where news_id = $id"));
    $new_PathBd = $new_PathBdArr['image'];
}


$Title = $_POST['Title'];
$content = $_POST['content'];
$Category = $_POST['Category'];


mysqli_query($con, "update News set image= '$new_PathBd', title= '$Title', content = '$content', category_id = $Category where news_id = $id");


header('Location: ../admin.php');
exit();
?>