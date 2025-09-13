<form method="post">
    Book Name<input type="text" name="BName"><br><br>

    Author<input type="text" name="BAuthor"><br><br>

    Price<input type="text" name="BPrice"><br><br>

    <input type="submit" name="mybtn" value="Save">
</form>

<?php

include("conn.php");

if(isset($_POST['mybtn']))
{
    
    $a=$_POST['BName'];
    $b=$_POST['BAuthor'];
    $c=$_POST['BPrice'];

    $stmt=$db->prepare("insert into book(bname,bauthor,bprice) values('$a','$b','$c')");

    $stmt->execute();
    echo "insert success";
}

?>