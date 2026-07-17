<?php 
include 'header.php';
include 'fetchclass.php';
include 'updateclass.php';
$obj = new validation();
$fetch = new Fetch();
$update = new Update;
if (isset($_GET['user'])) {
  $user_id=$encrypt->decrypt($_GET['user']);
    $user = $fetch->getUserById("users",$user_id);
  if ($user) {
	$user_id = $user['user_id'];
   $fname = $user['firstname'];
   $lname = $user['lastname'];
   $role = $user['role'];
   $email = $user['email'];
   $password = $user['password'];
  }
  else{
    header('location:index.php');
  }
}
if(isset($_POST['update_user'])){
	
	$user_id = $_POST['id'];

	$user = $fetch->getUserById("users",$user_id);

	$role = $user['role'];

	$fname = $_POST['fname'];
	$lname = $_POST['lname'];
	$email = $_POST['email'];
	$role = $_POST['role'];
	$password = $_POST['password'];


	$obj->required('Firstname', $fname);
	$obj->required('Lastname', $lname);
	$obj->required('Role', $role);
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

	
	if(!empty($password)){
		$obj->minLength('Password', $password, 5);
	}
	if(!empty($password)){
		$obj->maxLength('Password', $password, 20);
	}
	 // Kama hakuna error
    if (!$obj->hasErrors()) {

		$fname =  $encrypt->encrypt($_POST['fname']);
		$lname = $encrypt->encrypt($_POST['lname']);
		$role = $encrypt->encrypt($_POST['role']);
		$password =  password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Save data
        if ($update->updateUser($user_id,$fname, $lname, $role, $password)) {
            $_SESSION['user'] = "User Updated Successfully";   
			echo "<script>window.location='users.php';</script>"; 
				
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
								Update User
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->

								<div class="space-6"></div>


								<div class="input-group col-xs-9">
										<form action="update_user.php" method="POST">
										<label>First Name</label>
										<input type="text" class="form-control" name="fname" value="<?php echo $encrypt->decrypt($fname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Firstname'); ?></span>
										<br>

										<label>Last Name</label>
										<input type="text" class="form-control" name="lname" value="<?= $encrypt->decrypt($lname) ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Lastname'); ?></span>
										<br>

										<label>Role</label>

										<select name="role" class="form-control">
											<option value="secretary" <?= ($encrypt->decrypt($user['role']) == 'secretary') ? 'selected' : ''; ?>>Secretary</option>
											<option value="doctor" <?= ($encrypt->decrypt($user['role']) == 'doctor') ? 'selected' : ''; ?>>Doctor</option>
										</select><br>
										

										<label>Email</label>
										<input type="email" class="form-control" name="email" value="<?= $email ?>" readonly/><br>
										<span class="small danger"><?php echo $obj->error('Email'); ?></span>
										<br>

										<label>Password</label>
										<input type="password" class="form-control" name="password" value="<?= $password ?>"/><br>
										<span class="small danger"><?php echo $obj->error('Password'); ?></span>
										<br>


										<input type="hidden" name="id" value="<?= $user['user_id']; ?>">

										

										 <br> <br>
												<button class="btn btn-sm btn-info no-radius" name="update_user" type="submit">
													<i class="ace-icon fa fa-share"></i>
																		UPDATE USER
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

			