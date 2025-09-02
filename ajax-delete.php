<?
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$cmd_id = $_POST['id'];
$cmd_DeleteValues = mysqli_query($conn,"delete from comment where id = '$cmd_id' ");
if($cmd_DeleteValues){
	echo "1";
}else{
	echo "0";
}
?>
