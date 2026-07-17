<?php
include_once '../pages/db_conn.php';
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
        $today = date("Y-m-d");

        $sql = "SELECT * FROM $table
                WHERE patient_id = '$id'
                AND queue_date = '$today' AND status NOT IN ('Cancelled', 'Served')
                ORDER BY queue_id  DESC";

        $result = $this->conn()->query($sql);

        $data = array();

        if($result->num_rows > 0)
        {
            while($row = $result->fetch_assoc())
            {
                $data[] = $row;
            }

            return $data;
        }

        return false;
    }


    public function getQueueHistory($patient_id){
    $patient_id = (int)$patient_id;
    $today = date("Y-m-d");

    $sql = "SELECT *
            FROM queue_numbers
            WHERE patient_id = '$patient_id'
            AND (
                queue_date < '$today'
                OR
                (queue_date = '$today' AND status IN ('Served','Cancelled'))
            )
            ORDER BY queue_date DESC, queue_number DESC";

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

        $sql = "SELECT COUNT(*) AS total FROM queue_numbers WHERE queue_date = '$today' AND status = 'Waiting'";

        $result = $this->conn()->query($sql);

        if(!$result)
        {
            die($this->conn()->error);
        }

        $row = $result->fetch_assoc();

        return $row['total'];
    }

    public function getPatientProfile($id){
        $id = (int)$id;

        $sql = "SELECT *
                FROM patients
                WHERE patient_id = '$id'";

        $result = $this->conn()->query($sql);

        if($result->num_rows > 0)
        {
            return $result->fetch_assoc();
        }

        return false;
    }
    
}