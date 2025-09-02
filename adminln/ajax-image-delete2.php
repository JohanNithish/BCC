<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';

include "global-functions.php";
extract($_REQUEST);
$product_id = $_POST['product_id'];
$imagetype=$_POST['imagetype'];

if($product_id !=''){
$select_product_image=mysqli_query($conn,"select * from  registration where id='$product_id' "); 
$img_rows=mysqli_fetch_array($select_product_image);

$delimage = $img_rows['image'.$imagetype];
if($delimage !=''){
 unlink('uploads/business-images/'.$delimage);

}
 $update_product=mysqli_query($conn,"update registration set image".$imagetype." = '' where id='$product_id' ");

}