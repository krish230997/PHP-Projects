<?php

class Demo
{
    public $name,$id,$salary;
    public function __construct($name,$id,$salary)
    {
        echo "object has been created"."<br>";
        $this->name=$name;
        $this->id=$id;
        $this->salary=$salary;
    }
    
    public function __destruct()
    {
        echo "object has been destroyed";
    }
    
    public function dis()
    {
        echo "Name is ".$this->name."<br>";
        echo "ID is ".$this->id."<br>";
        echo "Salary is ".$this->salary."<br>";
    }
}

$obj1=new Demo("It",101,12000.6);


$obj1->dis();
?>