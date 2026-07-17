<?php
include_once 'db_conn.php';
class Validation extends DB
{
    private $errors = [];

    // Validate required field
    public function required($field, $value)
    {
        if (empty(trim($value))) {
            $this->errors[$field] = "$field is required.";
        }
    }

    // Validate email
    public function email($field, $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Invalid email format.";
        }
    }

    // Validate minimum length
    public function minLength($field, $value, $length)
    {
        if (strlen($value) < $length) {
            $this->errors[$field] = "$field must be at least $length characters.";
        }
    }

    // Validate maximum length
    public function maxLength($field, $value, $length)
    {
        if (strlen($value) > $length) {
            $this->errors[$field] = "$field must not exceed $length characters.";
        }
    }

     public function greaterThan($field, $value, $min)
    {
        if ($value <= $min) {
            $this->errors[$field] = "$field must be greater than $min";
        }
    }

     // Number only
    public function numberOnly($field, $value)
    {
        if (!preg_match('/^[0-9]+$/', $value)) {
            $this->errors[$field] = "$field must contain numbers only";
        }
    }

    // Text only
    public function textOnly($field, $value)
    {
        if (!preg_match('/^[a-zA-Z\s]+$/', $value)) {
            $this->errors[$field] = "$field must contain letters only";
        }
    }

    // Check if email exist
    public function emailExists($field, $email)
    {
        $email = mysqli_real_escape_string($this->conn(), $email);

        $sql = "SELECT * FROM patients WHERE email='$email'";

        $result = mysqli_query($this->conn(), $sql);

        if (mysqli_num_rows($result) > 0) {
            $this->errors[$field] = "Email already exists";
        }
    }

    // Check if email exist
    public function emailExists1($field, $email)
    {
        $email = mysqli_real_escape_string($this->conn(), $email);

        $sql = "SELECT * FROM users WHERE email='$email'";

        $result = mysqli_query($this->conn(), $sql);

        if (mysqli_num_rows($result) > 0) {
            $this->errors[$field] = "Email already exists";
        }
    }

    //exactly number
    public function exactLength($field, $value, $length)
{
    if (strlen($value) != $length) {
        $this->errors[$field] = "$field must be exactly $length digits";
    }
}

    // Get an error
     public function error($field)
    {
        return $this->errors[$field] ?? '';
    }

    // Check if validation passed
    public function hasErrors()
    {
        return !empty($this->errors);
    }


     // Method ya kuingiza patient
    public function insertPatient($fname, $sname, $lname, $gender, $phone, $email, $password)
    {

        $sql = "INSERT INTO patients(firstname, secondname, lastname, gender, phone, email, password )
                VALUES('$fname', '$sname', '$lname', '$gender','$phone', '$email', '$password')";

        // Execute Query
        return mysqli_query($this->conn(), $sql);
    }

    // Method ya kuingiza patient
    public function insertUser($fname, $lname, $role, $email, $password)
    {

        $sql = "INSERT INTO users(firstname, lastname, role, email, password )
                VALUES('$fname', '$lname', '$role', '$email', '$password')";

        // Execute Query
        return mysqli_query($this->conn(), $sql);
    }
}
?>