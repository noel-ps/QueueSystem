<?php

require_once "deleteclass.php";
include 'encryption.php';
$encrypt = new Encryption();

$delete = new Delete();

if(isset($_GET['patient_id']))
{
    $id = $encrypt->decrypt($_GET['patient_id']);

    if($delete->delete("patients", $id))
    {
        $_SESSION['patient'] = "Patient Deleted Successfully";   
        header("Location: patients.php");
        exit();
    }
    else
    {
        $fail = "Delete Failed";
        header("Location: patients.php");
    }
}


?>