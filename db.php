<?php
 $conn = new mysqli("localhost","root","Swayam@160905","php");
 if(!$conn){
    echo "Not connected";
 }else{
    echo "Connected";
 }
session_start();
?>