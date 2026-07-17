<?php

require_once "../pages/db_conn.php";

class Queue extends DB
{
    public function requestNumber($patient_id){
        $conn = $this->conn();

        $today = date("Y-m-d");

        // Angalia kama mgonjwa tayari ana namba ya leo
        $check = mysqli_query($conn,
            "SELECT * FROM queue_numbers
             WHERE patient_id='$patient_id'
             AND queue_date='$today'
             AND status IN('Waiting','Called')");

        if(mysqli_num_rows($check) > 0)
        {
            return "You already have a queue number today.";
        }

        // get next number
        $result = mysqli_query($conn,
            "SELECT MAX(queue_number) AS last_number
             FROM queue_numbers
             WHERE queue_date='$today'");

        $row = mysqli_fetch_assoc($result);

        if($row['last_number'] == NULL)
        {
            $queueNumber = 1;
        }
        else
        {
            $queueNumber = $row['last_number'] + 1;
        }

        $insert = mysqli_query($conn,
            "INSERT INTO queue_numbers(patient_id,queue_number,queue_date,status)
             VALUES('$patient_id','$queueNumber','$today','Waiting')");

        if($insert)
        {
            return $queueNumber;
        }

        return false;
    }
}