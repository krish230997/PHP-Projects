<?php
include_once 'dbConnection.php';
ob_start();
$name     = $_POST['name'];
$name     = ucwords(strtolower($name));
$course   = $_POST['course'];
$username = $_POST['username'];
$phno     = $_POST['phno'];
$password = $_POST['password'];
$branch   = $_POST['branch'];
$name     = stripslashes($name);
$name     = addslashes($name);
$name     = ucwords(strtolower($name));
$course   = stripslashes($course);
$course   = addslashes($course);
$username = stripslashes($username);
$username = addslashes($username);
$phno     = stripslashes($phno);
$phno     = addslashes($phno);
$password = stripslashes($password);
$password = addslashes($password);
$password = md5($password);

$filename=$_FILES["uploadfile"]["name"];

$tempname=$_FILES["uploadfile"]["tmp_name"];

$folder="image/".$filename;

move_uploaded_file($tempname,$folder);


$q3 = mysqli_query($con, "INSERT INTO user VALUES  (NULL,'$name','$branch','$course' ,'$username' ,'$phno', '$password','$folder')");
if($q3) {
    session_start();
    $_SESSION["username"] = $username;
    $_SESSION["name"]     = $name;
    
    header("location:ExamForm.php");
} else {
    header("location:index.php?q7=Username already exists. Please choose another&name=$name&username=$username&gender=$gender&phno=$phno&branch=$branch&rollno=$rollno");
}
ob_end_flush();
?>