<?php

$s="Itvedant is the class and Itvedant is Institute";

//$res=preg_match_all('/Itvedant/',$s,$array);

$res=preg_replace('/Itvedant/','mini',$s);

echo $res;
/*
if($res)
{
    print_r($array);
}
else
{
    echo "not matched";
}
*/
?>