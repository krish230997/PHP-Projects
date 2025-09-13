<form method="post">
Enter Number<input type="text" name="num">
<input type="submit">
</form>

<?php

$n=1234;
$s=0;

while($n!=0)
{
$r=$n%10;
$s=$s+$r;	
$n=$n/10;	
}
echo $s;

?>


