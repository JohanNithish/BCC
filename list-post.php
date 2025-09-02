<?php
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$user_mobile=$_SESSION['mobile'];
$user_id=$_SESSION['id'];
if($user_mobile==''){header("Location:user-login.php");}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Business Championz Community</title>
<link rel="shortcut icon" type="image/x-icon" href="assets/img/fav-icon.png">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
<link rel="stylesheet" href="assets/css/all.min.css">
<link rel="stylesheet" href="assets/css/plugins/magnificpopup.css">
<style type="text/css">
  .container{
    display: block !important;
  }
.wdth-80{
width: 90px;
}
.wdth-180{
width: 180px;
}
</style>
</head>
<body>

<? include "header-post.php"; ?>

<main class="container ms-sidebar">

<? include "side-bar.php"; ?>


<div class="card" style="box-shadow:unset;">
<div class="card-body pad-0">
<div class=" rounded  overflow-x-auto" >
<h4 class="fw-600 mft-17 mb-2">List Post <a href="add-post.php" class="btn btn-primary px-5 aling-cent" style="    float: right;
    padding: 5px 10px !important;">Add Post</a></h4>
<?  $select_post=mysqli_query($conn,"select * from  post  where 1=1 and created_by='$user_id'  $subqry $Suqry order by id desc "); 
if(mysqli_num_rows($select_post)>>0){ 

?>

<table class="table table-bordered business-table mt-4">
<thead>
<tr>
<th scope="col" >Date</th>
<th scope="col">Title</th>
<th scope="col">Document</th>
<th scope="col">Status</th>                                 
<th scope="col">Action</th>
</tr>
</thead>
<tbody>
<?   
   $SNo = 0;
   while($row_post=mysqli_fetch_array($select_post))
     
   { 
   $SNo = $SNo + 1; 
   $post_id=$row_post['id'];
   $title=$row_post['title'];
   $url=$row_post['url'];
   $type=$row_post['type'];
   $published_by=$row_post['published_by'];
   $created_by=$row_post['created_by'];
   $select_user_name=mysqli_query($conn,"select * from  user where Id='$created_by' ");
   $row_user_name=mysqli_fetch_array($select_user_name);
   $UserName=$row_user_name['name'];
   $image1=$row_post['image1'];
   $pdf=$row_post['pdf'];
   $status=$row_post['status'];
   $created_datetime=$row_post['created_datetime'];
if($status==1){
$Post_Status="<span class='text-success'>Approved</span>";
}else{
 $Post_Status="<span class='text-danger'>Dispproved</span>";
 
}
   ?>
<tr>
<td class="date-label"><?=date('d-m-Y',strtotime($created_datetime));?></td>


<td><? echo wordwrap($title, 20, "<br />\n"); ?></td>

<td><? if($type =='Image') { ?><a href="adminln/uploads/<?=$image1; ?>" target="_blank"><img src="adminln/uploads/<?=$image1; ?>" width="60px"></a><? } elseif($type =='URL') { ?><iframe width="180px" height="100px" src="https://www.youtube.com/embed/<?=$url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=0&fs=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe><? } elseif($type=='PDF' && $pdf!=''){ ?><a href="adminln/uploads/<?=$pdf; ?>" target="_blank"><img src="adminln/assets/images/Our/pdf.png" width="50px"></a><? }else{echo "-";} ?></td>
<td><?=$Post_Status; ?></td>

<td>
<div class="d-flex gap-2 order-actions">
<a href="add-post.php?id=<?=$post_id ?>" class="btn btn-add btn-sm" ><i class="fas fa-edit"></i></a>
</div>
</td>  
</tr>
<? } ?>
</tbody>
</table>

<? }else { echo "No Records Found!!!";} ?>
</div>
</div>
</div>


</main>


<!-- popup area starts-->
<div class="comment-popup">
<div class="comment-container ">
<div id="comment-output">
</div>
</div>
</div>
<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>