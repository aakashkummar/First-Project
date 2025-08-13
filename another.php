<?php
    

session_start();

include 'database.php';

$email = trim($_POST['email']);
$pass = MD5(trim($_POST['passwordd']));

$sql = "SELECT * FROM list WHERE email = '$email' AND passwordd = '$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['user'] = $email;
    $_SESSION['LAST_ACTIVITY'] = time();

    if (isset($_POST['remember'])) {
        setcookie("user_email", $email, time() + (86400 * 30), "/");
    }

    header("Location: dashboard.php");
} else{
    echo "<div style='display:flex; 
    flex-direction: column;
     justify-content: center;
    align-items: center;
    height: 90vh;
    font-size: 50px;'>
    Your Login Is Succesfull</div>";
    
}






?>