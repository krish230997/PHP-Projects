<?php

//this: it represent current object of the class.

class Test
{
    private $a,$b;

    public function input($a,$b)
    {
       $this->a=$a;
       $this->b=$b; 
    }
    public function add()
    {
        $c=$this->a+$this->b;
        return $c;
    }
}

if(isset($_REQUEST['btn']))
{
    $x=$_REQUEST['N1'];
    $y=$_REQUEST['N2'];
    
    $obj=new Test();
    $obj->input($x,$y);
    $s=$obj->add();
    echo $s;
}

?>

<form method="get">
    1st Number<input type="text" name="N1"><br><br>
    2nd Number<input type="text" name="N2"><br><br>
    <input type="submit" value="SHow" name="btn">  
</form>


