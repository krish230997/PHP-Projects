<form method="post">

1st<input type="text" name="n1"><br><br>
2nd<input type="text" name="n2"><br><br>
Choice<input type="text" name="choice"><br><br>
<input type="submit" value="Show">

</form>

<?php

$a=@$_POST['n1'];
$b=@$_POST['n2'];

$choice=@$_POST['choice'];

switch($choice)
{
	case 1:
		$c=$a+$b;
		echo "Add is ".$c;
		break;

	case 2:
		$c=$a-$b;
		echo "Sub is ".$c;
		break;
		
	case 3:
		$c=$a*$b;
		echo "Mul is ".$c;
		break;
		
	case 4:
		$c=$a/$b;
		echo "Div is ".$c;
		break;
}


?>