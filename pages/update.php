<?php
include 'classes.php';
$obj = new validation();

if(isset($_POST['update_patient'])){
    $patient_id = $_POST['id'];
	$fname = $_POST['fname'];
	$sname = $_POST['sname'];
	$lname = $_POST['lname'];
	$gender = $_POST['gender'];
	$phone = $_POST['phone'];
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

	


	if(!empty($password)){
		$obj->minLength('Password', $password, 5);
	}
	if(!empty($password)){
		$obj->maxLength('Password', $password, 20);
	}



	 // Kama hakuna error
    if (!$obj->hasErrors()) {

        // Save data
        if ($obj->updatePatient($patient_id, $fname, $sname, $lname, $gender, $phone, $email, $password)) {

            $success =
                "Data updated successfully";       
        }
    }

}


?>