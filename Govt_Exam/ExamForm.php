<head>
<head>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head> 
 
 
<form class="form-horizontal" enctype="multipart/form-data" style="width:30%;" name="form" action="sign.php" method="POST">
<fieldset>
<div class="form-group">
  <label class="col-md-12 control-label" for="name"></label>  
  <div class="col-md-12">
  <h3 align="center">Registration Form</h3>
    
  </div>
</div>

<div class="form-group col-md-12">
  <label for="name"></label>  
  
  <input id="name" name="" readonly placeholder="" value="Exam Fees: 200 Rs" class="form-control input-md" type="text">

</div>

<div class="form-group col-md-12">
  <label for="name"></label>  
  
  <input id="name" name="name" placeholder="Enter your name" class="form-control input-md" type="text">

</div>

<div class="form-group col-md-12">
      <select id="inputState" class="form-control" name="branch">
        <option selected>Select Branch</option>
        <option>Jogeshwari</option>
      </select>
</div>

<div class="form-group col-md-12">
      <select id="inputState" class="form-control" name="course">
        <option selected>Select Course</option>
        <option>HTML</option>
        <option>PHP</option>
        <option>Java</option>
      </select>
</div>

<div class="form-group col-md-12">
  <label for="username"></label>  
  
  <input id="name" name="username" placeholder="Enter Username" class="form-control input-md" type="text">

</div>

<div class="form-group col-md-12">
  <label for="username"></label>  
  
  <input id="name" name="phno" placeholder="Enter your mobile number" class="form-control input-md" type="text">

</div>

<div class="form-group col-md-12">
  <label for="password"></label>
 
    <input id="password" name="password" placeholder="Enter your password" class="form-control input-md" type="password">
 
</div>

<div class="form-group col-md-12">
  <label for="cpassword"></label>
 
    <input id="password" name="cpassword" placeholder="confirm password" class="form-control input-md" type="password">
 
</div>

<div class="form-group col-md-12">
    <label for="exampleFormControlFile1">
    <input type="file" name="uploadfile" class="form-control-file" id="exampleFormControlFile1">
 </div>

<div class="form-group col-md-12">
  <label for=""></label>
   
    <input  type="submit" value=" Register Now " class="btn btn-primary" style="text-align:center" />
  
</div>

</fieldset>
</form>
