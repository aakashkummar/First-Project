<?php 
session_start();
$time_duration=300;

if(!isset($_SESSION['user'])){
    header("location: login_process.php")
    exit;
}
if(isset($_SESSION['LAST_ACTIVITY']) && time() - $_SESSION['LAST_ACTIVITY'] > $time_duration){
    session_unset();
    session_destroy();
    header("location: login_process.php?timeout=1")
    exit;
}
$_SESSION['LAST_ACTIVITY'] =time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>WELCOME!!<?= $_SESSION['USER']?></h1>
    <?PHP if(isset($_COOKIE["user_email"])):?>
        <div>heello</div>
    <?php endif; ?>
    <a href="logout.php">Sucessfull</a>
</body>
</html>