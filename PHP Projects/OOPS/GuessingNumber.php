<form method="post">
    Enter Number<input type="text" name="Num">
    <input type="submit" value="Check">
</form>

<?php

class MinException extends Exception
{
    public function __construct()
    {
        echo "you have to enter big number";
    }

}

class MaxException extends Exception
{
    public function __construct()
    {
        echo "you have to enter small number";
    }
}

$n=@$_POST['Num'];

try
{
    if($n<25)
    {
        throw new MinException();
    }
    else if($n>25)
    {
        throw new MaxException();
    }
    else
    {
        echo "Congratualations!!! You Won";
    }
}

catch(Exception $e1)
{
    //echo $e1->getMessage();
    echo "my exception";
}


?>