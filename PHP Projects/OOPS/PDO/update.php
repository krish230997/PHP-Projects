<form method="post">
    Book Name<input type="text" name="BName"><br><br>
    Book ID<input type="text" name="BId"><br><br>
    <input type="submit" name="mybtn" value="Update">
</form>

<?php
include("conn.php");

if(isset($_POST['mybtn']))
{
    $a=$_POST['BName'];
    $b=$_POST['BId'];

    $stmt=$db->prepare("update book set bname='$a' where bid='$b'");

    $stmt->execute();

    echo "Update SUccess";

}


?>