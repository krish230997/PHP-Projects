<?php

abstract class MyAbstract
{
    abstract public function display($a,$b);
}

class Add extends MyAbstract
{
    public function display($a,$b)
    {
        $c=$a+$b;
        echo "Add is ".$c;
    }
}

class Sub extends MyAbstract
{
    public function display($a,$b)
    {
        $c=$a-$b;
        echo "Sub is ".$c;
    }
}

class Mul extends MyAbstract
{
    public function display($a,$b)
    {
        $c=$a*$b;
        echo "Mul is ".$c;
    }
}

$obj1=new Add();
$obj1->display(4,5);

$obj2=new Sub();
$obj2->display(5,2);

$obj3=new Mul();
$obj3->display(6,7);
?>