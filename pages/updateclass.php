<?php

require_once "db_conn.php";

class Update extends DB
{
    public function updatePatient($id, $firstname, $secondname,$lastname, $gender, $phone, $password)
    {
        $id = mysqli_real_escape_string($this->conn(), $id);
        $firstname = mysqli_real_escape_string($this->conn(), $firstname);
        $secondname = mysqli_real_escape_string($this->conn(), $secondname);
        $lastname = mysqli_real_escape_string($this->conn(), $lastname);
        $gender = mysqli_real_escape_string($this->conn(), $gender);
        $phone = mysqli_real_escape_string($this->conn(), $phone);
        $password = mysqli_real_escape_string($this->conn(), $password);

        $sql = "UPDATE patients SET
                firstname = '$firstname',
                secondname = '$secondname',
                lastname = '$lastname',
                gender = '$gender',
                phone = '$phone',
                password = '$password'
                WHERE patient_id = '$id'";

        if(mysqli_query($this->conn(), $sql))
        {
            return true;
        }
        else
        {
            return false;
        }
    }


    public function updateUser($id, $fname, $lname, $role, $password)
    {
        $id = mysqli_real_escape_string($this->conn(), $id);
        $fname = mysqli_real_escape_string($this->conn(), $fname);
        $lname = mysqli_real_escape_string($this->conn(), $lname);
        $role = mysqli_real_escape_string($this->conn(), $role);
        $password = mysqli_real_escape_string($this->conn(), $password);

        $sql = "UPDATE users SET firstname = '$fname', lastname = '$lname', role = '$role',
                password = '$password'
                WHERE user_id = '$id'";

        if(mysqli_query($this->conn(), $sql))
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function callPatient($id,$user){
        $status = "Called";

        $sql = "UPDATE queue_numbers SET status='$status', created_by ='$user' WHERE queue_id='$id'";

        return mysqli_query($this->conn(), $sql);
    }

    public function servePatient($id,$user){
        $status = "Served";

        $sql = "UPDATE queue_numbers SET status='$status', created_by ='$user' WHERE queue_id='$id'";

        return mysqli_query($this->conn(), $sql);
    }

    public function cancelPatient($id,$user){
        $status = "Cancelled";

        $sql = "UPDATE queue_numbers SET status='$status', created_by ='$user' WHERE queue_id='$id'";

        return mysqli_query($this->conn(), $sql);
    }
}