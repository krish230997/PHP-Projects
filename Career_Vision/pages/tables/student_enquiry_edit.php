<?php
session_start();


if(empty($_SESSION['User']))
{
session_destroy();
echo "<script>alert('You need to Login');window.location.href='../../index.php';</script>";
}



?>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Career Vision</title>
    <!-- Favicon-->
    <link rel="icon" href="../../images/icon.png" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap Core Css -->
    <link href="../../plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="../../plugins/node-waves/waves.css" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="../../plugins/animate-css/animate.css" rel="stylesheet" />

    <!-- JQuery DataTable Css -->
    <link href="../../plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">

    <!-- Custom Css -->
    <link href="../../css/style.css" rel="stylesheet">
	
	<!-- Bootstrap Select Css -->
    <link href="../../plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />
	
    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="../../css/themes/all-themes.css" rel="stylesheet" />
</head>

<body class="theme-red">
    <!-- Page Loader -->
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    <div class="search-bar">
        <div class="search-icon">
            <i class="material-icons">search</i>
        </div>
        <input type="text" placeholder="START TYPING...">
        <div class="close-search">
            <i class="material-icons">close</i>
        </div>
    </div>
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars"></a>
                <a class="navbar-brand" href="#"><b>Career Vision Computer Education</b></a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Call Search -->
                    <li><a href="javascript:void(0);" class="js-search" data-close="true"><i class="material-icons">search</i></a></li>
                    <!-- #END# Call Search -->
                    <!-- Notifications -->
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <i class="material-icons">notifications</i>
                            <span class="label-count">7</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">NOTIFICATIONS</li>
                            <li class="body">
                                <ul class="menu">
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-light-green">
                                                <i class="material-icons">person_add</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>12 new members joined</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 14 mins ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-cyan">
                                                <i class="material-icons">add_shopping_cart</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>4 sales made</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 22 mins ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-red">
                                                <i class="material-icons">delete_forever</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4><b>Nancy Doe</b> deleted account</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 3 hours ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-orange">
                                                <i class="material-icons">mode_edit</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4><b>Nancy</b> changed name</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 2 hours ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-blue-grey">
                                                <i class="material-icons">comment</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4><b>John</b> commented your post</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 4 hours ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-light-green">
                                                <i class="material-icons">cached</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4><b>John</b> updated status</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 3 hours ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-purple">
                                                <i class="material-icons">settings</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>Settings updated</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> Yesterday
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="footer">
                                <a href="javascript:void(0);">View All Notifications</a>
                            </li>
                        </ul>
                    </li>
                    <!-- #END# Notifications -->
                    <!-- Tasks -->
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <i class="material-icons">flag</i>
                            <span class="label-count">9</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">TASKS</li>
                            <li class="body">
                                <ul class="menu tasks">
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Footer display issue
                                                <small>32%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-pink" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 32%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Make new buttons
                                                <small>45%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-cyan" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 45%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Create new dashboard
                                                <small>54%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-teal" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 54%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Solve transition issue
                                                <small>65%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-orange" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 65%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Answer GitHub questions
                                                <small>92%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-purple" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 92%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="footer">
                                <a href="javascript:void(0);">View All Tasks</a>
                            </li>
                        </ul>
                    </li>
                    <!-- #END# Tasks -->
                    <li class="pull-right"><a href="javascript:void(0);" class="js-right-sidebar" data-close="true"><i class="material-icons">more_vert</i></a></li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- #Top Bar -->
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">
                <div class="image">
                    <img src="../../images/user.png" width="48" height="48" alt="User" />
                </div>
                <div class="info-container">
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><b>Hello <?php echo @$_SESSION['User']; ?></b></div>
                    <div class="email"><?php
					$conn=mysqli_connect('localhost','root','','prime');
					$s=$_SESSION['User'];
					$query="select * from admin_login where user='$s'";
					$res=mysqli_query($conn,$query);
					while($row=mysqli_fetch_assoc($res))
					{
						$x=$row['email'];
					}
					echo $x; ?></div>
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="javascript:void(0);"><i class="material-icons">person</i>Profile</a></li>
                            <li role="separator" class="divider"></li>
							<li><a href="update_password.php"><i class="material-icons">lock</i>New Password</a></li>
                            <li><a href="javascript:void(0);"><i class="material-icons">group</i>Followers</a></li>
                            
                            <li><a href="javascript:void(0);"><i class="material-icons">favorite</i>Likes</a></li>
                            <li role="separator" class="divider"></li>
                            <li><a href="../../logout.php"><i class="material-icons">input</i>Sign Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- #User Info -->
            <!-- Menu -->
			  			  <div class="menu">
                <ul class="list">
                    
                    <li class="active">
                        <a href="../../admin_portal.php">
                            <i class="material-icons">home</i>
                            <span>Home</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">layers</i>
                            <span>Institute Master</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="branch_list.php"><i class="material-icons">chevron_right</i><span>Branch Master</span></a>
                                    </li>
                                    <li>
                                        <a href="courses_list.php"><i class="material-icons">chevron_right</i><span>Courses</span></a>
                                    </li>
                                    <li>
                                        <a href="student_batches_list.php"><i class="material-icons">chevron_right</i><span>Batches</span></a>
                                    </li>
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">group</i>
                            <span>User Master</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="register_user_list.php">
											<i class="material-icons">chevron_right</i>
											<span>Registered Users</span>
										</a>
					
                                    </li>
                                    <li>
                                        <a href="block_users.php">
											<i class="material-icons">chevron_right</i>
											<span>Block Users</span>
										</a>
					
                                    </li>
                                    
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">help</i>
                            <span>Enquiry</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="../../student_enquiry.php">
											<i class="material-icons">chevron_right</i>
											<span>Add Enquiry</span>
										</a>
					
                                    </li>
									
                                    <li>
                                        <a href="student_enquiry_list.php">
											<i class="material-icons">chevron_right</i>
											<span>Search Enquiry</span>
										</a>
					
                                    </li>
									<li>
                                        <a href="follow_up_enquiry.php">
											<i class="material-icons">chevron_right</i>
											<span>Follow-Up Enquiry</span>
										</a>
					
                                    </li>
                                    
                                    
                        </ul>
                    </li>
	
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">person_add</i>
                            <span>Students</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="../../student_enroll.php"><i class="material-icons">chevron_right</i><span>Student Enrollment</span></a>
                                    </li>
									
									<li>
                                        <a href="student_enroll_list.php"><i class="material-icons">chevron_right</i><span>Student Master</span></a>
                                    </li>
									
                                    
									
                                    
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">playlist_add_check</i>
                            <span>Attendance</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="student_attendance.php"><i class="material-icons">chevron_right</i><span>Student Attendance</span></a>
                                    </li>
                                    <li>
                                        <a href="../../emp_attendance.php"><i class="material-icons">chevron_right</i><span>Employee Attendace</span></a>
                                    </li>
									
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">speaker_group</i>
                            <span>Accounts</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="fees_collection_list.php"><i class="material-icons">chevron_right</i><span>Fees Collection</span></a>
                                    </li>
                                    <li>
                                        <a href="emp_salray_list.php"><i class="material-icons">chevron_right</i><span>Employee Salary</span></a>
                                    </li>
									
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">report</i>
                            <span>Report</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="expense_list.php"><i class="material-icons">chevron_right</i><span>Expense Report</span></a>
                                    </li>
                                    <li>
                                        <a href="emp_att_list.php"><i class="material-icons">chevron_right</i><span>Employee Attendace Report</span></a>
                                    </li>
									
									<li>
                                        <a href="student_attendence_list.php"><i class="material-icons">chevron_right</i><span>Student Attendace Report</span></a>
                                    </li>
									
									<li>
                                        <a href="fees_collection_list.php"><i class="material-icons">chevron_right</i><span>Fees Collection Report</span></a>
                                    </li>
                                    
                        </ul>
                    </li>
			
                    <li class="header">LABELS</li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-red">donut_large</i>
                            <span>Important</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-amber">donut_large</i>
                            <span>Warning</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-light-blue">donut_large</i>
                            <span>Information</span>
                        </a>
                    </li>
                </ul>
            </div>
			 <!-- #Menu -->
            <!-- Footer -->
            
            <!-- #Footer -->
        </aside>
        <!-- #END# Left Sidebar -->
        <!-- Right Sidebar -->
        <aside id="rightsidebar" class="right-sidebar">
            <ul class="nav nav-tabs tab-nav-right" role="tablist">
                <li role="presentation" class="active"><a href="#skins" data-toggle="tab">SKINS</a></li>
                <li role="presentation"><a href="#settings" data-toggle="tab">SETTINGS</a></li>
            </ul>
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane fade in active in active" id="skins">
                    <ul class="demo-choose-skin">
                        <li data-theme="red" class="active">
                            <div class="red"></div>
                            <span>Red</span>
                        </li>
                        <li data-theme="pink">
                            <div class="pink"></div>
                            <span>Pink</span>
                        </li>
                        <li data-theme="purple">
                            <div class="purple"></div>
                            <span>Purple</span>
                        </li>
                        <li data-theme="deep-purple">
                            <div class="deep-purple"></div>
                            <span>Deep Purple</span>
                        </li>
                        <li data-theme="indigo">
                            <div class="indigo"></div>
                            <span>Indigo</span>
                        </li>
                        <li data-theme="blue">
                            <div class="blue"></div>
                            <span>Blue</span>
                        </li>
                        <li data-theme="light-blue">
                            <div class="light-blue"></div>
                            <span>Light Blue</span>
                        </li>
                        <li data-theme="cyan">
                            <div class="cyan"></div>
                            <span>Cyan</span>
                        </li>
                        <li data-theme="teal">
                            <div class="teal"></div>
                            <span>Teal</span>
                        </li>
                        <li data-theme="green">
                            <div class="green"></div>
                            <span>Green</span>
                        </li>
                        <li data-theme="light-green">
                            <div class="light-green"></div>
                            <span>Light Green</span>
                        </li>
                        <li data-theme="lime">
                            <div class="lime"></div>
                            <span>Lime</span>
                        </li>
                        <li data-theme="yellow">
                            <div class="yellow"></div>
                            <span>Yellow</span>
                        </li>
                        <li data-theme="amber">
                            <div class="amber"></div>
                            <span>Amber</span>
                        </li>
                        <li data-theme="orange">
                            <div class="orange"></div>
                            <span>Orange</span>
                        </li>
                        <li data-theme="deep-orange">
                            <div class="deep-orange"></div>
                            <span>Deep Orange</span>
                        </li>
                        <li data-theme="brown">
                            <div class="brown"></div>
                            <span>Brown</span>
                        </li>
                        <li data-theme="grey">
                            <div class="grey"></div>
                            <span>Grey</span>
                        </li>
                        <li data-theme="blue-grey">
                            <div class="blue-grey"></div>
                            <span>Blue Grey</span>
                        </li>
                        <li data-theme="black">
                            <div class="black"></div>
                            <span>Black</span>
                        </li>
                    </ul>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="settings">
                    <div class="demo-settings">
                        <p>GENERAL SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Report Panel Usage</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Email Redirect</span>
                                <div class="switch">
                                    <label><input type="checkbox"><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                        <p>SYSTEM SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Notifications</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Auto Updates</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                        <p>ACCOUNT SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Offline</span>
                                <div class="switch">
                                    <label><input type="checkbox"><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Location Permission</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </aside>
        <!-- #END# Right Sidebar -->
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                
            </div>
            <!-- Basic Examples -->
			<h1 style="font-size:25px">
                               Edit Student Enquiries
                            
                            </h1>
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            
							
							<a href="student_enquiry_list.php"><button type="button" class="btn btn-primary waves-effect" style="font-size:17px;"><b>Back</b></button></a>
                        </div>
                        <div class="body">
									<?php
						
										error_reporting(0);
										$conn=mysqli_connect('localhost','root','','prime');

										if(!$conn)
										{
										echo "not connected";
										}

										if(isset($_GET['edit']))
										{
											$edit_id=$_GET['edit'];

											$s=mysqli_query($conn,"select * from student_enquiry where id='$edit_id'");
											
											while($row=mysqli_fetch_array($s))
											{
												$id=$row['id'];
												$name=$row['name'];
												$email=$row['email'];
												$mobile=$row['mobile'];
												$contact=$row['contact'];
												$address=$row['address'];
												$enquired=$row['enquired'];
												$mode=$row["mode"];
												$comment=$row["comment"];
											}
											
										}



			?>

						<form id="sign_up" method="POST" action="">
							                            <div class="row clearfix">
                                <div class="col-md-6">
									<label for="email_address">Student Name</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">person</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="fn" value="<?php echo $name; ?>" placeholder="Enter Full Name" autocomplete="off" required>
										</div>
									</div>
                                </div>
								
								
								
								<div class="col-md-3">
									<label for="email_address">Followed By</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">person</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" value="<?php echo $enquired; ?>" name="enquired" placeholder="Enter Enquired Name"  autocomplete="off" required>
										</div>
									</div>
                                </div>
								
								<div class="col-md-3">
									<label for="email_address">Mode</label>
									<div class="input-group">
										<span class="input-group-addon">
												<i class="material-icons">business</i>
										</span>
										
										<select name="mode" class="form-control show-tick">
											<option>Select</option>
											<option value="by Call"
												<?php 
												if($mode=="by Call")
												{
													echo "selected";
												}
												?>
											>by Call</option>
											<option value="Walk in"
												<?php 
												if($mode=="Walk in")
												{
													echo "selected";
												}
												?>
											>Walk in</option>
											<option value="Other"
												<?php 
												if($mode=="Other")
												{
													echo "selected";
												}
												?>
											>Other</option>
											
										</select>
										
									</div>
                                </div>
						
								
                            </div>
							
							
							<div class="row clearfix">
                                <div class="col-md-4">
                                    <label for="email_address">Email ID</label>
									
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">email</i>
										</span>
										<div class="form-line">
											<input type="email" class="form-control" name="email" value="<?php echo $email; ?>" placeholder="Enter Email ID" autocomplete="off" required>
										</div>
									</div>

                                </div>
								
                                <div class="col-md-4">
									<label for="email_address">Mobile No.</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">phone_iphone</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="mobile" value="<?php echo $mobile; ?>" placeholder="Enter Mobile No." maxlength="10" autocomplete="off" required>
										</div>
									</div>
                                </div>
								
								<div class="col-md-4">
									<label for="email_address">Alternate Contact No.</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">phone</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="contact"  value="<?php echo $contact; ?>" maxlength="10" placeholder="Enter Alternate Contact No."  autocomplete="off" required>
										</div>
									</div>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-md-6">
									<label for="email_address">Comment</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">message</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" value="<?php echo $comment;?>" name="comment" placeholder="Enter Message here..."  autocomplete="off" required>
										</div>
									</div>
                                </div>
								
								<div class="col-md-6">
									<label for="email_address">Address</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">add_location</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="address" value="<?php echo $address; ?>" placeholder="Enter Address here..."  autocomplete="off" required>
										</div>
									</div>
                                </div>
								
                                
								
								
                            </div>
							
							<button class="btn btn-success waves-effect" name="upd" type="submit">Update</button>

                    
                </form>
                        </div>
                    </div>
                </div>
            </div>
			
			
			
            <!-- #END# Basic Examples -->
			
			
            
			
			<!-- Exportable Table -->
			
            <!-- #END# Exportable Table -->
			
        </div>
    </section>
	
	<?php
		
		if(isset($_POST['upd']))
		{
			$id=$_GET['edit'];
			
			$a=@$_POST['fn'];
			$b=@$_POST['email'];
			$c=@$_POST['mobile'];
			$d=@$_POST['contact'];
			$e=@$_POST['address'];
			$f=@$_POST['comment'];
			$g=@$_POST['enquired'];
			$h=@$_POST['mode'];
			
			$uq="update student_enquiry set name='$a',email='$b',mobile='$c',contact='$d',address='$e',comment='$f',mode='$h',enquired='$g' where id='$id'";
					
			$upd=mysqli_query($conn,$uq);
			if($upd)
			{
				echo "<script>window.location.href='student_enquiry_list.php';</script>";
			}
		}
	?>
							
    <!-- Jquery Core Js -->
    <script src="../../plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core Js -->
    <script src="../../plugins/bootstrap/js/bootstrap.js"></script>

    <!-- Select Plugin Js -->
    <script src="../../plugins/bootstrap-select/js/bootstrap-select.js"></script>

    <!-- Slimscroll Plugin Js -->
    <script src="../../plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="../../plugins/node-waves/waves.js"></script>
	
	<!-- Select Plugin Js -->
    <script src="../../plugins/bootstrap-select/js/bootstrap-select.js"></script>


    <!-- Jquery DataTable Plugin Js -->
    <script src="../../plugins/jquery-datatable/jquery.dataTables.js"></script>
    <script src="../../plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
    <script src="../../plugins/jquery-datatable/extensions/export/dataTables.buttons.min.js"></script>
    <script src="../../plugins/jquery-datatable/extensions/export/buttons.flash.min.js"></script>
    <script src="../../plugins/jquery-datatable/extensions/export/jszip.min.js"></script>
    <script src="../../plugins/jquery-datatable/extensions/export/pdfmake.min.js"></script>
    <script src="../../plugins/jquery-datatable/extensions/export/vfs_fonts.js"></script>
    <script src="../../plugins/jquery-datatable/extensions/export/buttons.html5.min.js"></script>
    <script src="../../plugins/jquery-datatable/extensions/export/buttons.print.min.js"></script>

    <!-- Custom Js -->
    <script src="../../js/admin.js"></script>
    <script src="../../js/pages/tables/jquery-datatable.js"></script>

    <!-- Demo Js -->
	    <script src="../../plugins/editable-table/mindmup-editabletable.js"></script>

    <!-- Custom Js -->
    
    <script src="../../js/pages/tables/editable-table.js"></script>
	
    <script src="../../js/demo.js"></script>
	
	
	
</body>

</html>
