<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
</head>

<?php
include("conn.php");

$q="select * from enrollment";

$res=mysqli_query($conn,$q);

?>
<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Course</th>
      <th scope="col">Contact</th>
      <th scope="col">Fees</th>
      <th scope="col">Address</th>
      <th scope="col">City</th>
      <th scope="col">DOB</th>
      <th scope="col">Profile</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  

<?php
while($row=mysqli_fetch_array($res))
{
    $photo=$row['photo'];
    
    ?>
<tbody>
    <tr>
      <th scope="row"><?php echo $row['id'];?></th>
      <td><?php echo $row['name'];?></td>
      <td><?php echo $row['email'];?></td>
      <td><?php echo $row['course'];?></td>
      <td><?php echo $row['contact'];?></td>
      <td><?php echo $row['fees'];?></td>
      <td><?php echo $row['address'];?></td>
      <td><?php echo $row['city'];?></td>
      <td><?php echo $row['dob'];?></td>
      <td><img src="<?php  echo $photo; ?>" height="100" width="100"></img></td>
      <td>
        <a onclick="return confirm('Are you Sure?')" href="delete.php?eid=<?php echo $row['id'];?>"><button type="button" class="btn btn-sm btn-danger">Delete</button></a>
        <a href="edit.php?eid=<?php echo $row['id'];?>"><button type="button" class="btn btn-sm btn-success">Edit</button></a>
        <a href="download.php?eid=<?php echo $row['id'];?>"><button type="button" class="btn btn-sm btn-info">Download</button></a>
      </td>
    </tr>
    
  </tbody>

    <?php

}

?>