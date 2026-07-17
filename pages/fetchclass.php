<?php
include_once 'db_conn.php';
class Fetch extends DB
{
     // Get all record
    public function getAll($table)
    {
        $sql = "SELECT * FROM $table";
        $result = $this->conn()->query($sql);

        if($result->num_rows > 0)
        {
            return $result;
        }

        return false;
    }

    // Get a specific record
    public function getById($table, $id)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM $table WHERE patient_id='$id'";
        $result = $this->conn()->query($sql);

        if($result->num_rows > 0)
        {
            return $result->fetch_assoc();
        }

        return false;
    }

    // Get a specific record
    public function getUserById($table, $id)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM $table WHERE user_id='$id'";
        $result = $this->conn()->query($sql);

        if($result->num_rows > 0)
        {
            return $result->fetch_assoc();
        }

        return false;
    }


    public function doctorQueue(){
        $today = date("Y-m-d");

        $sql = "SELECT queue_numbers.*,
                    patients.firstname,
                    patients.lastname
                FROM queue_numbers
                INNER JOIN patients
                ON queue_numbers.patient_id = patients.patient_id
                WHERE queue_numbers.queue_date = '$today'
                AND queue_numbers.status IN ('Waiting','Called')
                ORDER BY queue_numbers.queue_number ASC";

        $result = $this->conn()->query($sql);

        if(!$result)
        {
            die($this->conn()->error);
        }

        $data = array();

        while($row = $result->fetch_assoc())
        {
            $data[] = $row;
        }

        return $data;
    }

    public function historyQueue(){
        $today = date("Y-m-d");

        $sql = "SELECT queue_numbers.*,
                    patients.firstname,
                    patients.lastname
                FROM queue_numbers
                INNER JOIN patients
                ON queue_numbers.patient_id = patients.patient_id
                WHERE  queue_numbers.status IN ('Served','Cancelled')
                ORDER BY queue_numbers.queue_number ASC";

        $result = $this->conn()->query($sql);

        if(!$result)
        {
            die($this->conn()->error);
        }

        $data = array();

        while($row = $result->fetch_assoc())
        {
            $data[] = $row;
        }

        return $data;
    }

    public function servedToday(){
        $today = date("Y-m-d");

        $sql = "SELECT COUNT(*) AS total
                FROM queue_numbers
                WHERE queue_date = '$today'
                AND status = 'Served'";

        $result = $this->conn()->query($sql);

        if(!$result)
        {
            die($this->conn()->error);
        }

        $row = $result->fetch_assoc();

        return $row['total'];
    }

     public function waitingToday(){
        $today = date("Y-m-d");

        $sql = "SELECT COUNT(*) AS total
                FROM queue_numbers
                WHERE queue_date = '$today'
                AND status = 'Waiting'";

        $result = $this->conn()->query($sql);

        if(!$result)
        {
            die($this->conn()->error);
        }

        $row = $result->fetch_assoc();

        return $row['total'];
    }
    public function cancelToday(){
        $today = date("Y-m-d");

        $sql = "SELECT COUNT(*) AS total
                FROM queue_numbers
                WHERE queue_date = '$today'
                AND status = 'Cancelled'";

        $result = $this->conn()->query($sql);

        if(!$result)
        {
            die($this->conn()->error);
        }

        $row = $result->fetch_assoc();

        return $row['total'];
    }


    public function countUser(){

        $sql = "SELECT COUNT(*) AS total FROM users";

        $result = $this->conn()->query($sql);

        if(!$result)
        {
            die($this->conn()->error);
        }

        $row = $result->fetch_assoc();

        return $row['total'];
    }


    public function countPatients(){

        $sql = "SELECT COUNT(*) AS total FROM patients";

        $result = $this->conn()->query($sql);

        if(!$result)
        {
            die($this->conn()->error);
        }

        $row = $result->fetch_assoc();

        return $row['total'];
    }

    public function getUserProfile($id){
        $id = (int)$id;

        $sql = "SELECT *
                FROM users
                WHERE user_id = '$id'";

        $result = $this->conn()->query($sql);

        if($result->num_rows > 0)
        {
            return $result->fetch_assoc();
        }

        return false;
    }
}