<form method="post" action="Insert.php" enctype="multipart/form-data">

Name <input type="text" name="Sname"><br><br>

Email <input type="email" name="Semail"><br><br>

Contact <input type="number" name="Scontact"><br><br>

Salary <input type="text" name="Ssalary"><br><br>

DOB <input type="date" name="Sdob"><br><br>

Profile<input type="file" name="uploadfile"><br><br>

<input type="submit" value="Save">

</form>

<form method="post">
<input type="submit" value="Show" name="show">
</form>

<?php

if(isset($_POST['show']))
{
	include("show.php");
}

?>
