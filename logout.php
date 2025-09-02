<?

include "global-functions.php";

session_start();
setcookie('mobile', '', time()-3600);
 
setcookie('mobile', '', time() - 1000, "/");
setcookie('mobile', '', time() - 1000);

	unset($_SESSION['pay_type']);
	unset($_SESSION['ses_order_id']);
	unset($_SESSION['facebook_access_token']);
	unset($_SESSION['access_token']);
	session_unset();
    session_destroy();
    $_SESSION = array();

    header('location:user-login.php');


?>

