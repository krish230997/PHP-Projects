<?php

$i=1;
$a=0;
$b=1;
$c=0;
do{
	echo $c;
	$a=$b;
	$b=$c;
	$c=$a+$b;
	$i++;
}
while($i<=10);

?>

