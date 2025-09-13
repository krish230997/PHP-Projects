<?php

abstract class MyAbstract
{
    abstract public function show();

    public function display()
    {
        echo "this is non-abstract method";
    }
}

class TestClass extends MyAbstract
{
    public function show()
    {
        echo "this is abstract method";
    }
}

$obj=new TestClass();
$obj->show();
$obj->display();
?>