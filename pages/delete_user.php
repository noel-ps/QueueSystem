<?php 

require_once "deleteclass.php";
include 'encryption.php';
$encrypt = new Encryption();

$delete = new Delete();
if(isset($_GET['user_id']))
{
    $id = $encrypt->decrypt($_GET['user_id']);

    if($delete->deleteUser("users", $id))
    {
        $_SESSION['user'] = "User Deleted Successfully";
        header("Location: users.php");
        exit();
    }
    else
    {
        $fail = "Delete Failed";
        header("Location: users.php");
    }
}
?>