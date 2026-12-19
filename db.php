<?php
 $conn = new mysqli("localhost","root","Swayam@160905","php");
 if(!$conn){
    echo "Not connected";
 }
session_start();
?>