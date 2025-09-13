<form method="post">
Color<input type="color" name="col">
<input type="submit" value="Show">
</form>

<?php

$color=@$_POST['col'];

?>

<body bgcolor="<?php echo $color;?>">

