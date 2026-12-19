<?php
include 'db.php';

if(!$isset($_SESSION["id"])){
    header("Location:login.php");
}

if($_SERVER["REQUEST_METHOD"]==="GET"){
    $pid = $_GET["pid"];

    $sql = $conn -> prepare("delete from product where pid=?;");
    $sql -> bind_param("i",$pid);
    if($sql->execute()){
        header("Location:home.php");
    }

}
?>