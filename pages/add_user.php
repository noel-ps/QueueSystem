<?php 

include 'header.php';
$obj = new validation();

$fname = '';
$lname = '';
$email = '';
$role = '';
$password = '';

if(isset($_POST['add'])){
	$fname = $_POST['fname'];
	$lname = $_POST['lname'];
	$role = $_POST['role'];
	$email = $_POST['email'];
	$password = $_POST['password'];

	

	$obj->required('Firstname', $fname);
	$obj->required('Lastname', $lname);
	$obj->required('Role', $role);
	$obj->required('Email', $email);
	$obj->required('Password', $password);


	if(!empty($fname)){
		$obj->textOnly('Firstname', $fname);
	}
	if(!empty($fname)){
		$obj->minLength('Firstname', $fname, 3);
	}
	if(!empty($fname)){
		$obj->maxLength('Firstname', $fname, 15);
	}


	

	if(!empty($lname)){
		$obj->textOnly('Lastname', $lname);
	}
	if(!empty($lname)){
		$obj->minLength('Lastname', $lname, 3);
	}
	if(!empty($lname)){
		$obj->maxLength('Lastname', $lname, 15);
	}

	if(!empty($email)){
		$obj->email('Email', $email);
	}
	if(!empty($email)){
		$obj->emailExists1('Email', $email);
	}


	if(!empty($password)){
		$obj->minLength('Password', $password, 5);
	}
	if(!empty($password)){
		$obj->maxLength('Password', $password, 20);
	}



	 // Kama hakuna error
    if (!$obj->hasErrors()) {

	//encryption
		$fname =  $encrypt->encrypt($_POST['fname']);
		$lname = $encrypt->encrypt($_POST['lname']);
		$role = $encrypt->encrypt($_POST['role']);
		$email = $_POST['email'];
		$password = password_hash($_POST['password'], PASSWORD_DEFAULT);


        // Save data
        if ($obj->insertUser($fname,  $lname, $role, $email, $password)) {

           $_SESSION['user'] = "New User Registered Successfully";   
			echo "<script>window.location='users.php';</script>"; 

            
        }else{
            echo "<h1>Failed</h1>";
        }
    }

}
	
?>


<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="index.php">Home</a>
							</li>
							<li class="active">Users</li>
						</ul><!-- /.breadcrumb -->

						<div class="nav-search" id="nav-search">
							<form class="form-search">
								<span class="input-icon">
									<input type="text" placeholder="Search ..." class="nav-search-input" id="nav-search-input" autocomplete="off" />
									<i class="ace-icon fa fa-search nav-search-icon"></i>
								</span>
							</form>
						</div><!-- /.nav-search -->
					</div>

					<div class="page-content">

						<div class="page-header">
							<h1>
								Users
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->

								<div class="space-6"></div>


								<div class="input-group col-xs-9">
										<form action="add_user.php" method="POST">
										<label>First Name</label>
										<input type="text" class="form-control" name="fname" value="<?= htmlspecialchars($fname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Firstname'); ?></span>
										<br>


										<label>Last Name</label>
										<input type="text" class="form-control" name="lname" value="<?= htmlspecialchars($lname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Lastname'); ?></span>
										<br>

										<label>Role</label>

										<select name="role" class="form-control">
											<option value="secretary">Secretary</option>
											<option value="doctor">Doctor</option>
										</select><br>
										

										<label>Email</label>
										<input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Email'); ?></span>
										<br>

										<label>Password</label>
										<input type="password" class="form-control" name="password" value="<?= htmlspecialchars($password) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Password'); ?></span>
										<br>

										 <br> <br>
												<button class="btn btn-sm btn-info no-radius" name="add" type="submit">
													<i class="ace-icon fa fa-share"></i>
																		ADD USER
												</button>
										</form>
											
									</div>
		
								<div class="hr hr32 hr-dotted"></div>
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
	
<?php include 'footer.php'?>

			