<?php

include('php/config.php');

//Delete notices
if(isset($_GET['id'])){
    $noticeID = $_GET['id'];

    $delete = "DELETE FROM notices WHERE NoticeID='$noticeID'";

    $result = $con->query($delete);

    if($result){
        header('location:itsdprofile.php');
    }else{
        die($con->error);
    }
}

?>
