<?php

$x=30;
try{
    if($x<5)
    {
        echo $x;
    }   
    else
    {
        throw new Exception("Enter more tan");
    }
    
}
catch(Exception $e)
{
    echo $e->getMessage();
   // echo "error";
}
finally{
    echo "Done";
}


?>