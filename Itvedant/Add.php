
<?php

$a=@$_POST['n1'];
$b=@$_POST['n2'];

$c=$a+$b;
?>

<form method="post">
1st Number<input type="text" name="n1"><br><br>
2nd Number<input type="text" name="n2"><br><br>
Answer<input type="text" value="<?php echo $c; ?>"><br><br>
<input type="submit" value="ADD">
</form>
