<?php

require_once "pages/db_conn.php";

class Login extends DB
{
    public function login($role, $email, $password){
    if ($role == "staff") {
        $idColumn = "user_id";
        $table = "users";
    } else {
        $table = "patients";
        $idColumn = "patient_id";
    }

    $email = mysqli_real_escape_string($this->conn(), $email);

    $sql = "SELECT * FROM $table WHERE email='$email'";

    $result = mysqli_query($this->conn(), $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row[$idColumn];
            $_SESSION['name'] = $row['firstname'];
            $_SESSION['sname'] = $row['lastname'];
            $_SESSION['role'] = $role;
            $_SESSION['welcome'] = "Welcome ";

            return true;
        }
    }

    
    return "Invalid Username or Password.";
}
}