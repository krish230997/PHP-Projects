<form method="post">
1st No.<input type="text" name="n1"><br><br>
2nd No.<input type="text" name="n2"><br><br>
Choice
<select name="choice">
	<option>+</option>
	<option>-</option>
	<option>*</option>
	<option>/</option>
</select><br><br>

<input type="submit" value="Show Result"><br><br>

</form>


<?php

$a=@$_POST['n1'];
$b=@$_POST['n2'];

$choice=@$_POST['choice'];

if($choice=="+")
{
	$c=$a+$b;
}
else if($choice=="-")
{
	$c=$a-$b;
}
else if($choice=="*")
{
	$c=$a*$b;
}
else
{
	$c=$a/$b;
}

?>



Answer<input type="text" value="<?php echo $c;?>">