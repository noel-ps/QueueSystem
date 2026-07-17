<?php
include_once '../pages/db_conn.php';
class Update extends DB
{
    public function cancelRequest($id,$user){
        $status = "Cancelled";

        $sql = "UPDATE queue_numbers SET status='$status', created_by = '$user' WHERE queue_id='$id'";

        $result = mysqli_query($this->conn(), $sql);

        if($result)
        {
            return true;
        }

        return false;
    }
        

   
    
}