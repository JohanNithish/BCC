<?
$Pagename=basename($_SERVER['PHP_SELF']); 
$select_user_name=mysqli_query($conn,"select * from registration where mobile='$user_mobile' ");
$row_user_name=mysqli_fetch_array($select_user_name);
$UserName=$row_user_name['name'];
$FullName=ucwords(strtolower($row_user_name['name'].' '.$row_user_name['lname']));
$profile_picture=$row_user_name['profile_picture'];
$user_created=date('Y-m-d', strtotime($row_user_name['created_datetime']));


?>
<header class="header">
    <div class="w-100">
    <div class="w-100 mob-header">
        <div class="logo-search">
        <a href="home.php"><img src="assets/img/logo.png"  class="logo-img"></a>
         
        </div>

<div class="header-mid d-flex align-items-center gap-2">

<? $select_total_points=mysqli_query($conn,"select sum(points) AS Total_points  from daily_point where mobile='$user_mobile' "); 
$fetch_total_points = mysqli_fetch_array($select_total_points);
$TotalPoints=$fetch_total_points['Total_points'];
?> <p class="mb-0 lh-base mob-fs-12">Score <span class="text-danger fw-bold"><?if($TotalPoints!=''){echo $TotalPoints;}else{echo "0";}?></span> PTS</p>
   <a class="btn btn-primary rounded-circle add-points mob-fs-12" tooltip="Add Points" flow="left" href="add-point.php"><i class="fas fa-plus"></i></a>

</div>
        <div class="user-actions">
            <div class="mob-on">
            <div class="action-btn toggle-icon">
              <svg fill="#000000" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" 
xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="30px" 
viewBox="0 0 24.75 24.75" xml:space="preserve">
  <g>
    <path d="M0,3.375c0-0.6,0.896-1.2,2-1.2h20.75c1.104,0,2,0.6,2,1.2s-0.896,1.2-2,1.2H2C0.896,4.575,0,3.979,0,3.375z 
             M22.75,10.875H2c-1.104,0-2,0.6-2,1.2c0,0.6,0.896,1.2,2,1.2h20.75c1.104,0,2-0.6,2-1.2
             C24.75,11.479,23.855,10.875,22.75,10.875z 
             M22.75,19.375H2c-1.104,0-2,0.6-2,1.2s0.896,1.2,2,1.2h20.75c1.104,0,2-0.6,2-1.2
             S23.855,19.375,22.75,19.375z"/>
  </g>
</svg>

        </div><p class="fs-12 mb-0 text-center mob-username">Hi, <?=$UserName;?></p>
        </div>

        <div class="mob-off">
            <div class="action-btn"><img src="<? if($profile_picture==''){echo "assets/img/user-icon.jpg";}else{ echo "adminln/uploads/profile-images/".$profile_picture;} ?>" class="profile_pic">
                <div class="w-100 text-center header-name">  <p>Hi, <?=$UserName;?></p></div>
            <div class="dropdown-list">

                 <a href="logout.php" class="dropdown-item">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>
        </div>
             
        </div>
  
        </div>
          
</div>
    </header>