<?php

require_once "db_conn.php";

class Delete extends DB
{
    public function delete($table, $id)
    {
        $id = mysqli_real_escape_string($this->conn(), $id);

        $sql = "DELETE FROM $table WHERE patient_id = '$id'";

        if(mysqli_query($this->conn(), $sql))
        {
            return true;
        }

        return false;
    }

    public function deleteUser($table, $id)
    {
        $id = mysqli_real_escape_string($this->conn(), $id);

        $sql = "DELETE FROM $table WHERE user_id = '$id'";

        if(mysqli_query($this->conn(), $sql))
        {
            return true;
        }

        return false;
    }
}