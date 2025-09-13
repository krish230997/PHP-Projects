<?php

abstract class A
{
    public function dis()
    {

        return $this->name;
    }

    abstract public function get();
}

class D extends A
{
    public function get()
    {
        echo "abstract";
        
    }

}

$obj=new D();
$obj->name="Krish";
echo $obj->dis();
$obj->get();
?>