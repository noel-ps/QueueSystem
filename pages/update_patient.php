<?php 
include 'header.php';
include 'fetchclass.php';
include 'updateclass.php';
$obj = new validation();
$fetch = new Fetch();
$update = new Update;

if (isset($_GET['patient'])) {
	
  $patient_id=$encrypt->decrypt($_GET['patient']);
	$patient = $fetch->getById("patients",$patient_id);
  if ($patient) {
	$patient_id = $patient['patient_id'];
   $fname = $patient['firstname'];
   $sname = $patient['secondname'];
   $lname = $patient['lastname'];
   $gender = $patient['gender'];
   $phone = $patient['phone'];
   $email = $patient['email'];
   $password = $patient['password'];
  }
  else{
		$_SESSION['patient'] = "Failed try again";
        echo "<script> window.location='patients.php'; </script>";
  }
}

if(isset($_POST['update_patient'])){
	
	$patient_id = $_POST['id'];

	$patient = $fetch->getById("patients",$patient_id);

	$gender = $patient['gender'];

	$fname = $_POST['fname'];
	$sname = $_POST['sname'];
	$lname = $_POST['lname'];
	$email = $_POST['email'];
	$gender = $_POST['gender'];
	$phone = $_POST['phone'];
	$password = $_POST['password'];


	$obj->required('Firstname', $fname);
	$obj->required('Secondname', $sname);
	$obj->required('Lastname', $lname);
	$obj->required('Phone', $phone);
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
		$password =  password_hash($_POST['password'], PASSWORD_DEFAULT);



        // Save data
        if ($update->updatePatient($patient_id,$fname, $sname, $lname, $gender, $phone, $password)) {
            $_SESSION['patient'] = "Patient Updated Successfully";   
				echo "<script>window.location='patients.php';</script>"; 
				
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
								<a href="index.php">Purchases</a>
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
								Update Patients
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->

								<div class="space-6"></div>


								<div class="input-group col-xs-9">
										<form action="update_patient.php" method="POST">
										<label>First Name</label>
										<input type="text" class="form-control" name="fname" value="<?php echo $encrypt->decrypt($fname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Firstname'); ?></span>
										<br>

										<label>Second Name</label>
										<input type="text" class="form-control" name="sname" value="<?= $encrypt->decrypt($sname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Secondname'); ?></span>
										<br>

										<label>Last Name</label>
										<input type="text" class="form-control" name="lname" value="<?= $encrypt->decrypt($lname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Lastname'); ?></span>
										<br>

										<label>Gender</label>

										<select name="gender" class="form-control">
											<option value="male" <?= ($encrypt->decrypt($patient['gender']) == 'male') ? 'selected' : ''; ?>>Male</option>
											<option value="female" <?= ($encrypt->decrypt($patient['gender']) == 'female') ? 'selected' : ''; ?>>Female</option>
										</select><br>
										

										<label>Phone</label>
										<input type="number" class="form-control" name="phone" value="<?= $encrypt->decrypt($phone) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Phone'); ?></span>
										<br>

										<label>Email</label>
										<input type="email" class="form-control" name="email" value="<?= $email ?>" readonly/><br>
										<span class="small danger"><?php echo $obj->error('Email'); ?></span>
										<br>

										<label>Password</label>
										<input type="password" class="form-control" name="password" value="<?= $password ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Password'); ?></span>
										<br>


										<input type="hidden" name="id" value="<?= $patient['patient_id']; ?>">

										

										 <br> <br>
												<button class="btn btn-sm btn-info no-radius" name="update_patient" type="submit">
													<i class="ace-icon fa fa-share"></i>
																		UPDATE PATIENT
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

			