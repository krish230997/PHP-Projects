<form method="post">
Color<input type="color" name="col">
<input type="submit" value="Show">
</form>

<?php

$col=@$_POST['col'];

//echo $col;
?>

<body bgcolor="<?php echo $col;?>">