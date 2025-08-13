<?php
    $host="localhost";
    $dbname="hello";
    $username="root";
    $password="";


    $conn=new mysqli($host,$username,$password,$dbname);

    if($conn->connect_error){
        die("connection" . $conn->connect_error);
    }
    
    if($_SERVER["REQUEST_METHOD"]=="POST"){

        $name=trim($_POST['name']);
        $email=trim($_POST['email']);
        $password=trim($_POST['passwordd']);
        $mobile_number=trim($_POST['mobile_number']);
        $stmt=$conn->prepare("INSERT INTO list (name,mobile_number,email,passwordd) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi",$name,$email,$password,$mobile_number);

        if($stmt->execute()){
            echo "Successfully done";
        }
        else{
            echo "Failed".$conn->error;
        }
        $stmt->close();
    }
    $conn->close();
?>