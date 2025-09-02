<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
$currentdate = date('Y-m-d');
$sel_values=mysqli_query($conn,"select * from registration order by id desc"); 
$totalusers = mysqli_num_rows($sel_values);
$Expire_date_before = date('Y-m-d',strtotime('+30 days',strtotime($currentdate)));

$Update_query = mysqli_query($conn,"update registration set is_active=0 where 1=1 and date(expire_date) <= '$currentdate' and is_active=1");

$select_inactive = mysqli_query($conn,"select * from registration where  is_active=0");
$select_active = mysqli_query($conn,"select * from registration where  is_active=1");

$select_post = mysqli_query($conn,"select * from post where  status=0");

$select_comment = mysqli_query($conn,"select * from comment where  status=0");
?><body>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
<div class="col">
<div class="card radius-10  bg-danger  bg-gradient" >
<div class="card-body">
<a href="list-users.php?is_active=0">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Unapproved Members</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_inactive); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10" style="background: #0b8f00;">
<div class="card-body">
<a href="list-users.php?is_active=1">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Approved Members</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_active); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-danger  bg-gradient" style="background-color: #784ea1 !important;">
<div class="card-body">
<a href="list-users.php?is_active=0">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Total</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_inactive) + mysqli_num_rows($select_active); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10  bg-danger " >
<div class="card-body">
<a href="list-commands.php?status=0">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Unapproved Comments</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_comment); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10  bg-danger " >
<div class="card-body">
<a href="list-post.php?status=0">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Unapproved Post</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_post); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>


<? /*
<h6 class="mb-0 text-uppercase">Approved Users</h6>
<hr />
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
<div class="col">
<div class="card radius-10 bg-primary  Printed bg-gradient" style="background-color: #784ea1 !important;">
<div class="card-body">
<a href="list-users.php?is_active=1&type=MEM">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">IMPA Members</p>
<h4 class="my-1 text-white"><?=$row_approvalusers['AppMEM']; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-primary  Printed bg-gradient">
<div class="card-body">
<a href="list-users.php?is_active=1&type=BEM">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Business Entrepreneurs</p>
<h4 class="my-1 text-white"><?=$row_approvalusers['AppBEM']; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-danger Shipped bg-gradient">
<div class="card-body">
<a href="list-users.php?is_active=1&type=B2B">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">B2B</p>
<h4 class="my-1 text-white"><?=$row_approvalusers['AppB2B']; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-danger  bg-gradient">
<div class="card-body">
<a href="list-users.php?is_active=1">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Total</p>
<h4 class="my-1 text-white"><?=$row_approvalusers['App']; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

<h6 class="mb-0 text-uppercase">Renewal Reminder</h6>
<hr />

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
<div class="col">
<div class="card radius-10 bg-primary  Printed bg-gradient" style="background-color: #784ea1 !important;">
<div class="card-body">
<a href="list-renewal.php?type=MEM">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">IMPA Members</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_expire_renewal_mem); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-primary  Printed bg-gradient">
<div class="card-body">
<a href="list-renewal.php?type=BEM">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Business Entrepreneurs</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_expire_renewal_bem); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-danger Shipped bg-gradient">
<div class="card-body">
<a href="list-renewal.php?type=B2B">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">B2B</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_expire_renewal_b2b); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-danger  bg-gradient">
<div class="card-body">
<a href="list-renewal.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Total</p>
<h4 class="my-1 text-white"><?=mysqli_num_rows($select_expire_renewal); ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bx-user"></i>
</div>
</div></a>
</div>
</div>
</div>
</div>

</div>
</div>	
</div> */ ?>
<?php  
}
include 'template.php';

?>