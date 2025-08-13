<?php
    $host="localhost";
    $dbname="hello";
    $username="root";   
    $password="";


    $conn=new mysqli($host,$username,$password,$dbname);

    if($conn->connect_error){
        die("connection" . $conn->connect_error);
    }
?>