<!-- Update notice -->
<?php
require 'php/config.php';

$noticeID=$_POST["nid"];
$noticeTitle=$_POST["ntitle"];
$noticeDate=$_POST["ndate"];
$noticeContent=$_POST["ncontent"];

if(empty($noticeID)||empty($noticeTitle)||empty($noticeDate)||empty($noticeContent)){
    echo '<script>alert("All Required!");window.location.href="itsdprofile.php";</script>'; 
    
}else{
    $sql="UPDATE notices SET Title='$noticeTitle',Date='$noticeDate',Content='$noticeContent' WHERE NoticeID='$noticeID' ";
    if($con->query($sql)){
        echo '<script>alert("Successfully Updated!");window.location.href="itsdprofile.php";</script>'; 
    }else{
        echo '<script>alert("Not Updated!");</script>'; 
}
}
?>