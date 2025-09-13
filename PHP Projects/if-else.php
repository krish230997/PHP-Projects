<form method="post">
Enter Age<input type="text" name="age">
<input type="submit" value="Show">
<form>

<?php

$age=@$_POST['age'];

if($age>=18)
{
	echo "Eligible";
}
else
{
	echo "Not eligible";
}

?>