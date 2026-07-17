<?php 

include 'header.php';
$obj = new validation();


$fname = '';
$sname = '';
$lname = '';
$gender = '';
$phone = '';
$email = '';
$password = '';

if(isset($_POST['add'])){
	$fname = $_POST['fname'];
	$sname = $_POST['sname'];
	$lname = $_POST['lname'];
	$gender = $_POST['gender'];
	$phone = $_POST['phone'];
	$email = $_POST['email'];
	$password = $_POST['password'];

	

	$obj->required('Firstname', $fname);
	$obj->required('Secondname', $sname);
	$obj->required('Lastname', $lname);
	$obj->required('Phone', $phone);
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


	if(!empty($sname)){
		$obj->textOnly('Secondname', $sname);
	}
	if(!empty($sname)){
		$obj->minLength('Secondname', $sname, 3);
	}
	if(!empty($sname)){
		$obj->maxLength('Secondname', $sname, 15);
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


	if(!empty($phone)){
		$obj->numberOnly('Phone', $phone);
	}
	if(!empty($phone)){
		$obj->exactLength('Phone', $phone, 10);
	}

	if(!empty($email)){
		$obj->email('Email', $email);
	}
	if(!empty($email)){
		$obj->emailExists('Email', $email);
	}


	if(!empty($password)){
		$obj->minLength('Password', $password, 5);
	}
	if(!empty($password)){
		$obj->maxLength('Password', $password, 20);
	}



	 // Kama hakuna error
    if (!$obj->hasErrors()) {

		$fname =  $encrypt->encrypt($_POST['fname']);
		$sname =  $encrypt->encrypt($_POST['sname']);
		$lname =  $encrypt->encrypt($_POST['lname']);
		$gender =  $encrypt->encrypt($_POST['gender']);
		$phone =  $encrypt->encrypt($_POST['phone']);
		$email =  $_POST['email'];
		$password =  password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Save data
        if ($obj->insertPatient($fname, $sname, $lname, $gender, $phone, $email, $password)) {
			$_SESSION['patient'] = "New Patient Successfully Registered";
            echo "<script> window.location='patients.php'; </script>";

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
								<a href="index.php">Dashboard</a>
							</li>
							<li class="active">Patients</li>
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
								Patients
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->

								<div class="space-6"></div>


								<div class="input-group col-xs-9">
										<form action="add_patient.php" method="POST">
										<label>First Name</label>
										<input type="text" class="form-control" name="fname" value="<?= htmlspecialchars($fname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Firstname'); ?></span>
										<br>

										<label>Second Name</label>
										<input type="text" class="form-control" name="sname" value="<?= htmlspecialchars($sname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Secondname'); ?></span>
										<br>

										<label>Last Name</label>
										<input type="text" class="form-control" name="lname" value="<?= htmlspecialchars($lname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Lastname'); ?></span>
										<br>

										<label>Gender</label>

										<select name="gender" class="form-control">
											<option value="male">Male</option>
											<option value="female">Female</option>
										</select><br>
										

										<label>Phone</label>
										<input type="number" class="form-control" name="phone" value="<?= htmlspecialchars($phone) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Phone'); ?></span>
										<br>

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
																		ADD PATIENTS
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

			