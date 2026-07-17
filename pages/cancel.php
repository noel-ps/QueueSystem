<?php
include 'updateclass.php';
 $queue = new Update();

if(isset($_GET['queue_id']))
{
    $id = $_GET['queue_id'];

   

    if($queue->cancelPatient($id,$_SESSION['user_id']))
    {
        header("Location: queue.php");
        exit();
    }
    else
    {
        header("Location: queue.php");
        exit();
    }
}