<?PHP session_start();
session_unset();
session_destroy();
setcookie("user_email",$email,time()-3600,"/");
    header("location: dashboard.php")

?>