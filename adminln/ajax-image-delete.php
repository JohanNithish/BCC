<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';

include "global-functions.php";
extract($_REQUEST);
$post_id = $_POST['post_id'];
$imagetype=$_POST['imagetype'];

if($post_id !=''){
$select_post_image=mysqli_query($conn,"select * from post where id='$post_id' "); 
$img_rows=mysqli_fetch_array($select_post_image);

$delimage = $img_rows['image'.$imagetype];
if($delimage !=''){
 unlink('uploads/'.$delimage);
}
 $update_post=mysqli_query($conn,"update post set image".$imagetype." = '' where id='$post_id' ");

}