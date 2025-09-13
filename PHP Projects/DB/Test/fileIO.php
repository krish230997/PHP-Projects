

<?php

$a=$_POST['Name']

fwrite($obj,$a);

$obj=fopen("test.txt","a+");

fwrite($obj,"Welcome to the file");

//$res=fread($obj,filesize("test.txt"));

//echo $res;

fclose($obj);

echo "file created successfully";

?>