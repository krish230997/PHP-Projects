<?php

$a=array(10,20,30,40,50);

print_r($a);

$x=101;
$y=120.3;
$z="itvedant";
echo var_dump($x);
echo var_dump($z);
?>

a 5,2,1,3,6   =>1,2,3,5,6
  0 1 2 3 4

a[0] > a[1] swap the 

2 5 1 3 6

a[1] > a[2] swap

for($i=0;$i<5;$i++)
{
    for($j=$i+1;$j<5;$j++)
    {
        if($a[$i] > $a[$j])
        {
            $t=$a[$i];
            $a[$i]=$a[$j];
            $a[$j]=$t;
        }
    }
}

foreach($a as $i)
{
    echo $i;
}

