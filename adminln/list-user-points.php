<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$UID=$_SESSION['UID'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($fromDate =='' && $endDate ==''){
$fromDate=date("Y-m-01");
$endDate=date('Y-m-t');
}

 $select_points=mysqli_query($conn,"select *, sum(points) AS total_points  from daily_point where mobile='$client_name' and (date(date) BETWEEN '".$fromDate."' and '".$endDate."') group by date ORDER BY date desc "); 
$count_num = mysqli_num_rows($select_points);
  

$select_total_points=mysqli_query($conn,"select sum(points) AS Total_points  from daily_point where mobile='$client_name' and (date(date) BETWEEN '".$fromDate."' and '".$endDate."') "); 
$fetch_total_points = mysqli_fetch_array($select_total_points);
$TotalPoints=$fetch_total_points['Total_points'];
 

?>

        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">User Points</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">List Post</li>
              </ol>
            </nav>
          </div>
        </div>
        
        <hr/>
        <form action="<?=$_SERVER['PHP_SELF'];?>" class="mb-3" method="post">
<div class="row gap-2">
<div class="col-md-4 mar-t-5">
  <label  class="form-label" for="inputFirstName" >Select User</label>
<select class="form-select mar-t-5" name="client_name" id="client_name" required>
<option value="" >Select User</option>
<? 
$sql=mysqli_query($conn,"select * from registration where is_active=1 ORDER BY name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['mobile']?>" <? if($row['mobile'] == $client_name) { ?>selected<? } ?> ><? echo stripslashes($row['name']); echo ' - '; echo $row['mobile'];?></option>

<?
}
?>  </select>
</div>
<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>"  name="fromDate">

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>"  name="endDate">

</div>

<div class="col-lg-3 d-flex gap-2 flex-wrap mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">
<a href="list-user-points.php" class="btn btn-danger">Clear</a>
</div>



</div> 
</form>


<? if($count_num !=0 ){ ?>
  <h5 class="mb-3 lh-base">Total Points: <span class="text-danger"><?=$TotalPoints;?></span></h5>
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered w-100">
<thead>
<tr>
<th class="d-none">Sno</th>
<th>Task Date</th>
<th>Overall Points</th>
<th>Positive Point</th>
<th>Admin Point</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_points=mysqli_fetch_array($select_points))
{ 
$SNo = $SNo + 1; 
$khm_id=$row_points['id'];
$task_name=$row_points['task_name'];
$mobile=$row_points['mobile'];
$date=$row_points['date'];
$points = $row_points['total_points'];

$points_tot = mysqli_query($conn, "select COALESCE(sum(points),0) as admin_points from daily_point where mobile='$mobile' and type='Admin' and date='$date' ");
$points_tot = mysqli_fetch_array($points_tot);
$admin_points = $points_tot['admin_points'];
$positive_points = $points-$admin_points;
?>
<tr>
<td class="d-none"><?=$SNo;?></td>
<td ><?=date('d-m-Y', strtotime($date)); ?>
</td>
<td><?=$points; ?></td>
<td><?=$positive_points; ?></td>
<td><?=$admin_points; ?></td> 
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>

<? }elseif($client_name==''){echo "Please select a username!!";}  else{
  echo "No Records Found";
} ?>



<?php

}

include 'template.php';

?>