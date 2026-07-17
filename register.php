<?php

include 'pages/classes.php';
include 'pages/encryption.php';
$encrypt = new Encryption();

$obj = new validation();


$fname = '';
$sname = '';
$lname = '';
$gender = '';
$phone = '';
$email = '';
$password = '';

if(isset($_POST['register'])){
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
			$_SESSION['register'] = "Successfully Registered";
            echo "<script> window.location='index.php'; </script>";

        }
    }

}
?>


<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta
      name="author"
      content="Mark Otto, Jacob Thornton, and Bootstrap contributors"
    />
    <meta name="generator" content="Astro v5.13.2" />
    <title>QUEUE SYSTEM </title>
    
    <script src="assets/dist/js/color-modes.js"></script>
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet" />
    <meta name="theme-color" content="#712cf9" />
    <link href="sign-in.css" rel="stylesheet" />
    <style>
        html,
body {
  height: 100%;
}

.form-signin {
  max-width: 330px;
  padding: 1rem;
}

.form-signin .form-floating:focus-within {
  z-index: 2;
}

.form-signin input[type="email"] {
  margin-bottom: -1px;
  border-bottom-right-radius: 0;
  border-bottom-left-radius: 0;
}

.form-signin input[type="password"] {
  margin-bottom: 10px;
  border-top-left-radius: 0;
  border-top-right-radius: 0;
}
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }
      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
      .b-example-divider {
        width: 100%;
        height: 3rem;
        background-color: #0000001a;
        border: solid rgba(0, 0, 0, 0.15);
        border-width: 1px 0;
        box-shadow:
          inset 0 0.5em 1.5em #0000001a,
          inset 0 0.125em 0.5em #00000026;
      }
      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }
      .bi {
        vertical-align: -0.125em;
        fill: currentColor;
      }
      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }
      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }
      .btn-bd-primary {
        --bd-violet-bg: #712cf9;
        --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
        --bs-btn-font-weight: 600;
        --bs-btn-color: var(--bs-white);
        --bs-btn-bg: var(--bd-violet-bg);
        --bs-btn-border-color: var(--bd-violet-bg);
        --bs-btn-hover-color: var(--bs-white);
        --bs-btn-hover-bg: #6528e0;
        --bs-btn-hover-border-color: #6528e0;
        --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
        --bs-btn-active-color: var(--bs-btn-hover-color);
        --bs-btn-active-bg: #5a23c8;
        --bs-btn-active-border-color: #5a23c8;
      }
      .bd-mode-toggle {
        z-index: 1500;
      }
      .bd-mode-toggle .bi {
        width: 1em;
        height: 1em;
      }
      .bd-mode-toggle .dropdown-menu .active .bi {
        display: block !important;
      }
    </style>
  </head>
  <body class="d-flex align-items-center py-4 bg-body-tertiary">
    <main class="form-signin w-100 m-auto">
      <form method="POST" action="register.php">
        
        <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
        <div class="form-floating">
          <input  type="text" name="fname" value="<?= htmlspecialchars($fname) ?>" class="form-control" id="floatingInput" placeholder="Noel"
          />
          <label for="">First Name</label>
          <span class="small danger"><?php echo $obj->error('Firstname'); ?></span>
        </div>
        <div class="form-floating">
          <input  type="text" name="sname" value="<?= htmlspecialchars($sname) ?>" class="form-control" id="floatingInput" placeholder="name@example.com"
          />
          <label for="">Second Name</label>
          <span class="small danger"><?php echo $obj->error('Secondname'); ?></span>
        </div>
        <div class="form-floating">
          <input  type="text" name="lname" value="<?= htmlspecialchars($lname) ?>" class="form-control" id="floatingInput" placeholder="name@example.com"
          />
          <label for="">Last Name</label>
          <span class="small danger"><?php echo $obj->error('Lastname'); ?></span>
        </div>
        <div class="form-floating">
          <select name="gender" id=""  class="form-control">
            <option value="male">Male</option>
            <option value="female">Female</option>
          </select>
          <label for="">Gender</label>
        </div>
        <div class="form-floating">
          <input  type="number" name="phone" value="<?= htmlspecialchars($phone) ?>" class="form-control" id="floatingInput" placeholder="name@example.com"
          />
          <label for="">Phone Number</label>
          <span class="small danger"><?php echo $obj->error('Phone'); ?></span>
        </div>
        <div class="form-floating">
          <input  type="email" name="email" value="<?= htmlspecialchars($email) ?>" class="form-control" id="floatingInput" placeholder="name@example.com"
          />
          <label for="">Email address</label>
          <span class="small danger"><?php echo $obj->error('Email'); ?></span>
        </div>
        
        <div class="form-floating">
          <input type="password" name="password" value="<?= htmlspecialchars($password) ?>" class="form-control" id="floatingPassword" placeholder="Password"
          />
          <label for="">Password</label>
          <span class="small danger"><?php echo $obj->error('Password'); ?></span>
        </div>

        <div>
            <label for=""><a href="index.php" class="nav-link">Login Here</a></label>
        </div>

        
        <button name="register" class="btn btn-primary w-100 py-2" type="submit">
          Sign in
        </button>
        <p class="mt-5 mb-3 text-body-secondary">&copy; 2015–2026</p>
      </form>
    </main>
  </body>
</html>
