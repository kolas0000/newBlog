<?php
$con = mysqli_connect('MySQL-8.4', 'root', '', 'NewsBlog' );


$tmp_file = $_FILES['Image']['tmp_name'];
$new_pathFile = "../Image/".$_FILES['Image']['name'];
move_uploaded_file($tmp_file, $new_pathFile);
$new_PathBd = "Image/".$_FILES['Image']['name'];

$Title = $_POST['Title'];
$content = $_POST['content'];
$Category = $_POST['Category'];
$datePosting = date('Y-m-d');

$sql = "insert into News(image, title, content, category_id, publish_date )
    values ('$new_PathBd', '$Title', '$content', $Category, '$datePosting')";
    $result = mysqli_query($con, $sql);

header('Location: ../index.php');
exit();
?>