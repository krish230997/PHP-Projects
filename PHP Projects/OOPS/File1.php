<?php

class Demo
{
    public function show()
    {
        echo "this is my member function";
    }

    public function add($a,$b)
    {
        $c=$a+$b;
        echo "Addition is ".$c;
    }
}

$a=$_REQUEST['n1'];
$b=$_REQUEST['n2'];
$x=new Demo();
$x->show();
$x->add($a,$b);
?>

<form method="post">
    1st No<input type="text" name="n1"><br>
    2nd No<input type="text" name="n2"><br>
    <input type="submit">
</form>