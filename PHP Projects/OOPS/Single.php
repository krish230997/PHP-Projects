<?php

class A
{
    public $x;
    public function disA()
    {
        $this->x=10;
        echo "this is class A";
    }
}

class B extends A
{
    public function disB()
    {
        A::disA();
        echo "this is class B".$this->x;
    }
}

$obj=new B();
//$obj->disA();
$obj->disB();
?>