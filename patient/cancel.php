<?php

include 'updateclass.php';
$queue = new Update();

if(isset($_GET['queue_id']))
{
    $id = intval($_GET['queue_id']);

    $result = $queue->cancelRequest($id,$_SESSION['user_id']);

    if($result)
    {
        header("Location: index.php");
        exit();
    }
    else
    {
        header("Location: index.php");
        exit();
    }
}