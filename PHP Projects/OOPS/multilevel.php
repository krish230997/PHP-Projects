<?php

class A
{
    public $x;
    public function disA()
    {
        $this->x=5;
    }
}

class B extends A
{
    public $y;
    public function disB()
    {
        A::disA();
        $this->y=$this->x*$this->x;
        echo $this->y;
    }
}

class C extends B
{
    public function disC()
    {
        B::disB();
        $z=$this->x+$this->y;
        echo $z;
    }
}

$obj=new C();
$obj->disC();
?>