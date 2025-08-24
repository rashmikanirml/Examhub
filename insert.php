<?php
require 'php/config.php';

$noticeID=$_POST["nid"];
$noticeTitle=$_POST["ntitle"];
$noticeDate=$_POST["ndate"];
$noticeContent=$_POST["ncontent"];

$sql="INSERT INTO notices VALUES ('$noticeID','$noticeTitle','$noticeDate','$noticeContent')";



if($con->query($sql)){
    echo '<script>alert("Successfully Added!");window.location.href="itsdprofile.php";</script>'; 
}else{
    echo "Error".$com->error;
}
$con->close();

?>