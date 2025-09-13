<form method="get">

Name<input type="text" name="sname"><br><br>

Roll<input type="text" name="sroll"><br><br>

Marks<input type="text" name="smarks"><br><br>

<input type="submit" value="Show">

</form>


<?php

$name=@$_GET['sname'];

$roll=@$_GET['sroll'];

$marks=@$_GET['smarks'];

echo "Student Name is ".$name;
echo "<br>Student Roll is ".$roll;
echo "<br>Student Marks is ".$marks;

?>