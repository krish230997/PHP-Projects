Welcome !

<br><br><br><br>    

<?php
session_start();

if(empty($_SESSION['user']))
{
    ?>
    <script>
        alert("You need to Login!");window.location.href='loginform.php';
        </script>
    <?php
}


$name=$_SESSION['user'];

echo "Hello ".$name;

?>

<a href="logout.php"><input type="submit" value="Logout"></a>