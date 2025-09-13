<?php
session_start();


if(empty($_SESSION['User']))
{
session_destroy();
echo "<script>alert('You need to Login');window.location.href='index.php';</script>";
}


?>

<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <title>Career Vision</title>
    <!-- Favicon-->
    <link rel="icon" href="images/icon.png" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap Core Css -->
    <link href="plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="plugins/node-waves/waves.css" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="plugins/animate-css/animate.css" rel="stylesheet" />

    <!-- Morris Chart Css-->
    <link href="plugins/morrisjs/morris.css" rel="stylesheet" />

    <!-- Bootstrap Spinner Css -->
    <link href="plugins/jquery-spinner/css/bootstrap-spinner.css" rel="stylesheet">

    <!-- Bootstrap Tagsinput Css -->
    <link href="plugins/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet">

    <!-- Bootstrap Select Css -->
    <link href="plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />
	
	
    <!-- Custom Css -->
    <link href="css/style.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="css/themes/all-themes.css" rel="stylesheet" />

	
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
    <!-- Top Bar -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars"></a>
                <a class="navbar-brand" href="index.html">Career Vision Computer Education </a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Call Search -->
                    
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
                    <img src="images/user.png" width="48" height="48" alt="User" />
                </div>
                <div class="info-container">
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><b>Hello <?php echo @$_SESSION['User']; ?></b></div>
                    <div class="email"><?php
					include("conn.php");	//connection
					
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
                            <li><a href="pages/tables/user_profile.php"><i class="material-icons">person</i>Profile</a></li>
                            <li role="separator" class="divider"></li>
							<li><a href="#" data-toggle="modal" data-target="#smallModal"><i class="material-icons">lock</i>New Password</a></li>
                            <li><a href="javascript:void(0);"><i class="material-icons">group</i>Followers</a></li>
                            
                            <li><a href="javascript:void(0);"><i class="material-icons">favorite</i>Likes</a></li>
                            <li role="separator" class="divider"></li>
                            <li><a href="logout.php"><i class="material-icons">input</i>Sign Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- #User Info -->
			  <!-- Menu -->
			               <div class="menu">
                <ul class="list">
                    
                    <li class="active">
                        <a href="admin_portal.php">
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
                                        <a href="pages/tables/branch_list.php"><i class="material-icons">chevron_right</i><span>Branch Master</span></a>
                                    </li>
                                    <li>
                                        <a href="pages/tables/courses_list.php"><i class="material-icons">chevron_right</i><span>Courses</span></a>
                                    </li>
                                    <li>
                                        <a href="pages/tables/student_batches_list.php"><i class="material-icons">chevron_right</i><span>Batches</span></a>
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
                                        <a href="pages/tables/register_user_list.php">
											<i class="material-icons">chevron_right</i>
											<span>Registered Users</span>
										</a>
					
                                    </li>
                                    <li>
                                        <a href="pages/tables/block_users.php">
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
                                        <a href="student_enquiry.php">
											<i class="material-icons">chevron_right</i>
											<span>Add Enquiry</span>
										</a>
					
                                    </li>
									
                                    <li>
                                        <a href="pages/tables/student_enquiry_list.php">
											<i class="material-icons">chevron_right</i>
											<span>Search Enquiry</span>
										</a>
					
                                    </li>
									<li>
                                        <a href="pages/tables/follow_up_enquiry.php">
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
                                        <a href="student_enroll.php"><i class="material-icons">chevron_right</i><span>Student Enrollment</span></a>
                                    </li>
									
									<li>
                                        <a href="pages/tables/student_enroll_list.php"><i class="material-icons">chevron_right</i><span>Student Master</span></a>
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
                                        <a href="pages/tables/student_attendance.php"><i class="material-icons">chevron_right</i><span>Student Attendance</span></a>
                                    </li>
                                    <li>
                                        <a href="emp_attendance.php"><i class="material-icons">chevron_right</i><span>Employee Attendace</span></a>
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
                                        <a href="pages/tables/fees_collection_list.php"><i class="material-icons">chevron_right</i><span>Fees Collection</span></a>
                                    </li>
                                    <li>
                                        <a href="pages/tables/emp_salray_list.php"><i class="material-icons">chevron_right</i><span>Employee Salary</span></a>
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
                                        <a href="pages/tables/expense_list.php"><i class="material-icons">chevron_right</i><span>Expense Report</span></a>
                                    </li>
                                    <li>
                                        <a href="pages/tables/emp_att_list.php"><i class="material-icons">chevron_right</i><span>Employee Attendace Report</span></a>
                                    </li>
									
									<li>
                                        <a href="pages/tables/student_attendence_list.php"><i class="material-icons">chevron_right</i><span>Student Attendace Report</span></a>
                                    </li>
									
									<li>
                                        <a href="pages/tables/fees_collection_list.php"><i class="material-icons">chevron_right</i><span>Fees Collection Report</span></a>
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
                <h2>Student Enrollment</h2>
            </div>
			

            <!-- Widgets -->
	<form method="post" action="student_enroll_insert.php" enctype="multipart/form-data">
           <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
								
							<h2 style="font-size:22px"><b>Personal Details</b></h2>	
							
					</div>
                         <div class="body">
						 
                            <div class="row clearfix">
                                <div class="col-md-6">
									<label for="email_address">Full Name</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">person</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="fn" placeholder="Enter Full Name" autocomplete="off" required>
										</div>
									</div>
                                </div>
								
								
								
								<div class="col-md-3">
									<label for="email_address">Job Profile</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">business</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="occupation" placeholder="Enter Job Profile" autocomplete="off" required>
										</div>
									</div>
                                </div>
								
								<div class="col-md-3">
                                    <label for="email_address">Date of Birth</label>
									
                                    <div class="input-group">
										
										<div class="form-line">
											<input type="date" class="form-control" name="Dob" placeholder="Enter Email ID"  autocomplete="off" required>
										</div>
									</div>

                                </div>
								
                            </div>

                            <div class="row clearfix">
                                 <div class="col-md-4">
									
									<label for="email_address">Qualification</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">school</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="education" placeholder="Enter Qualification" autocomplete="off" required>
										</div>
									</div>
                                
                                </div>
								
								<div class="col-md-4">
									<label for="email_address">Father Name</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">person</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="mname" placeholder="Enter Father Name" autocomplete="off" required>
										</div>
									</div>
                                </div>

                                <div class="col-md-4">
									<label for="email_address">Gender</label>
									
										<div class="demo-radio-button">
									
											<input name="group1" value="Male" type="radio" class="with-gap" id="radio_3" />
											<label for="radio_3">Male</label>
											<input name="group1" value="Female" type="radio" id="radio_4" class="with-gap" />
											<label for="radio_4">Female</label>
											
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
											<input type="email" class="form-control" name="email" placeholder="Enter Email ID" autocomplete="off" required>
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
											<input type="text" class="form-control" name="mobile" maxlength="10" placeholder="Enter Mobile No."  autocomplete="off" required>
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
											<input type="text" class="form-control" name="contact" maxlength="10" placeholder="Enter Alternate Contact No."  autocomplete="off" required>
										</div>
									</div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Widgets -->
			
			<div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
								
							<h2 style="font-size:22px"><b>Address Details</b></h2>	
							
					</div>
                         <div class="body">
                            <div class="row clearfix">
                                <div class="col-md-12">
									<label for="email_address">Address</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <textarea rows="3" class="form-control no-resize" name="address" placeholder="Please Enter your address here..." autocomplete="off" required></textarea>
                                        </div>
                                    </div>
                                </div>
								
							
                            </div>

                            <div class="row clearfix">
                                <div class="col-md-4">
									<label for="email_address">City</label>
									<div class="input-group">
										<span class="input-group-addon">
												<i class="material-icons">add_location</i>
											</span>
										<select name="city" class="form-control show-tick">
											
											<option>Mumbai</option>
											<option>Delhi</option>
											<option>Pune</option>
											<option>Chennai</option>
											<option>Other</option>
										</select>
									</div>
                                </div>
								
								<div class="col-md-4">
									<label for="email_address">Pin Code</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">vpn_key</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="pin" placeholder="Enter Pin Code"  autocomplete="off" required>
										</div>
									</div>
                                </div>
								
								<div class="col-md-4">
                                    <label for="email_address">State</label>
									
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">person_pin_circle</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="state" placeholder="Enter Your State"  autocomplete="off" required>
										</div>
									</div>

                                </div>

                            </div>
							
                        </div>
                    </div>
                </div>
            </div>
            <!-- CPU Usage -->
           <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
								
							<h2 style="font-size:22px"><b>Course Details</b></h2>
							
					</div>
                         <div class="body">
						 


                            <div class="row clearfix">
							
								<div class="col-md-4">
									<label for="email_address">Batch Days</label>
									<div class="input-group">
										<span class="input-group-addon">
												<i class="material-icons">group</i>
										</span>
										
										<select name="batch" class="form-control show-tick">
											<option>Only Sunday</option>
											<option>Daily</option>
											<option>M-W-F</option>
											<option>T-T-S</option>
											
										</select>
										
									</div>
								</div>
							
                                <div class="col-md-4">
                                    <label for="email_address">Date of Admission</label>
									
                                    <div class="input-group">
										
										<div class="form-line">
											<input type="date" class="form-control" name="doa" placeholder="Enter Email ID"  autocomplete="off" required>
										</div>
									</div>

                                </div>
								
								<div class="col-md-4">
                                    <label for="email_address">Photo</label>
									
                                    <div class="input-group">
										<span class="input-group-addon">
												<i class="material-icons">add_a_photo</i>
										</span>
										<div class="form-line">
											<input type="file" class="form-control" name="photo" placeholder="Enter Email ID" >
										</div>
									</div>

                                </div>
								
							<!--	&emsp;<button name="sub" class="btn btn-success waves-effect" type="submit">Save</button>
								</form>-->
                            </div>
							
							
							                            <div class="row clearfix">
								<div class="col-md-4">
									<label for="email_address">Course Module</label>
									<div class="input-group">
										<span class="input-group-addon">
												<i class="material-icons">school</i>
										</span>
										
										<select class="form-control right-check" name="Module">
											<?php 

											$query="select * from courses";

											$res=mysqli_query($conn,$query);

											while($row=mysqli_fetch_array($res)):; ?>
											<option value="<?php echo $row[1]; ?>"><?php echo $row[1]; ?></option>
											<?php endwhile; ?>
											
										</select>
													
									</div>
								</div>
								
								<div class="col-md-4">
									<label for="email_address">Select Course</label>
									<div class="input-group">
										<span class="input-group-addon">
												<i class="material-icons">school</i>
										</span>
										
										<div id="Tname">
										<select class="form-control" multiple="multiple" name="Course[]">
											<?php 

											$query="select * from courses";

											$res=mysqli_query($conn,$query);

											while($row=mysqli_fetch_array($res)):; ?>
											<option value="<?php echo $row[2]; ?>"><?php echo $row[2]; ?></option>
											<?php endwhile; ?>
										</select>
											</div>
										
									</div>
								</div>
								
								<div class="col-md-4">
									<label for="email_address">Course Fees</label>
                                    <div class="input-group">
										<span class="input-group-addon">
											<i class="material-icons">attach_money</i>
										</span>
										<div class="form-line">
											<input type="text" class="form-control" name="fees" placeholder="Enter Course Fees"  autocomplete="off" required>
										</div>
									</div>
                                </div>
								
								
								&emsp;<button class="btn btn-success waves-effect" name="save" type="submit">Save</button>
                            </div>
							
                        </div>
                    </div>
                </div>
            </div>
			
		</form>	
            <!-- #END# CPU Usage -->
			      
			
			
			<!-- #END# CPU Usage -->
			
            
        </div>
    </section>
	
    <!-- Jquery Core Js -->
    <script src="plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core Js -->
    <script src="plugins/bootstrap/js/bootstrap.js"></script>

    <!-- Select Plugin Js -->
    <script src="plugins/bootstrap-select/js/bootstrap-select.js"></script>

	<!-- Dropzone Plugin Js -->
    <script src="plugins/dropzone/dropzone.js"></script>

    <!-- Input Mask Plugin Js -->
    <script src="plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

	
    <!-- Slimscroll Plugin Js -->
    <script src="plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="plugins/node-waves/waves.js"></script>

    <!-- Jquery CountTo Plugin Js -->
    <script src="plugins/jquery-countto/jquery.countTo.js"></script>

    <!-- Morris Plugin Js -->
    <script src="plugins/raphael/raphael.min.js"></script>
    <script src="plugins/morrisjs/morris.js"></script>

    <!-- ChartJs -->
    <script src="plugins/chartjs/Chart.bundle.js"></script>

    <!-- Flot Charts Plugin Js -->
    <script src="plugins/flot-charts/jquery.flot.js"></script>
    <script src="plugins/flot-charts/jquery.flot.resize.js"></script>
    <script src="plugins/flot-charts/jquery.flot.pie.js"></script>
    <script src="plugins/flot-charts/jquery.flot.categories.js"></script>
    <script src="plugins/flot-charts/jquery.flot.time.js"></script>

    <!-- Sparkline Chart Plugin Js -->
    <script src="plugins/jquery-sparkline/jquery.sparkline.js"></script>

    <!-- Custom Js -->
    <script src="js/admin.js"></script>
    <script src="js/pages/index.js"></script>
	
	

    <!-- Demo Js -->
  

  <script src="js/demo.js"></script>
  
	
	<div class="modal fade" id="smallModal" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-bg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title" id="smallModalLabel" style="font-size:25px">Update Password</h2>
                        <hr>
						</div>
                        <div class="modal-body">
                           <form method="post" action="pages/tables/update_password_admin.php">
                                <label for="email_address">Email ID</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" id="email_address" class="form-control" placeholder="Enter your email address" name="email" >
                                    </div>
                                </div>
                                <label for="password">Old Password</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="password" id="password" class="form-control" placeholder="Enter your Old password" name="opass" >
                                    </div>
                                </div>

                                <label for="password">New Password</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="password" id="password" class="form-control" placeholder="Enter your New password" name="npass" >
                                    </div>
                                </div>
								
                                <button type="submit" class="btn btn-primary m-t-15 waves-effect">Update</button>
                            </form>
                        </div>
                        <div class="modal-footer">
                            
                            <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>
                    </div>
                </div>
            </div>
			
</body>





</html>
