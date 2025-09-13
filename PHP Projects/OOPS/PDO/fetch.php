<?php

include("conn.php");

$stmt=$db->query("select * from book");

$results=$stmt->fetchall();

foreach($results as $row)
{
    $bid=htmlentities($row['bid']);
    $bname=htmlentities($row['bname']);
    $bauthor=htmlentities($row['bauthor']);
    $bprice=htmlentities($row['bprice']);

    echo "Book ID:".$bid."<br>";
    echo "Book Name:".$bname."<br>";
    echo "Book Author:".$bauthor."<br>";
    echo "Book Price:".$bprice."<br>";
    echo "<br>==============================================<br>";
}

?>