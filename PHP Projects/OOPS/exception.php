<form method="post">
    Enter Age<input type="text" name="Age">
    <input type="submit" value="Check">
</form>
<?php

$age=@$_POST['Age'];

try
{
    if($age<18)
    {
        throw new AException("You are not eligible");
    }
    else
    {
        echo "You are eligible";
    }
}
catch(AException $e)
{
    echo $e->getMessage();
}

?>