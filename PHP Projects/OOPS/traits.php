<?php

trait A
{
    public function fun1()
    {
        echo "this is my first trail";
    }
}

class B
{
    use A;
}

$obj=new B();
$obj->fun1();
?>