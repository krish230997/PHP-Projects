<?php
/*
$f=fopen("sample.txt","r+");

//fwrite($f,"Nice to Meet you");

echo fread($f,filesize("sample.txt"));

fclose($f);

echo "Done";
*/

$st=unlink("sample.txt");

if($st)
{
	echo "Done";
}

?>