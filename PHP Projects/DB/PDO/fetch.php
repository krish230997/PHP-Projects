<?php
include("conn.php");

$stmt=$db->query("select * from emp");

$result=$stmt->fetchall();

foreach($result as $row){
    $a=htmlentities($row['id']);
    $b=htmlentities($row['name']);
    $c=htmlentities($row['email']);
    $d=htmlentities($row['salary']);

    echo $a." ".$b." ".$c." ".$d;
}

?>