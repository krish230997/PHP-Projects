<?php

interface MyInterface
{
    public function fun1();
    public function fun2();
}

class Test implements MyInterface
{
    public function fun1()
    {
        echo "this is first method of interface";
    }

    public function fun2()
    {
        echo "second method";
    }
}

$obj=new Test();
$obj->fun1();
$obj->fun2();
?>