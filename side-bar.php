<?
$Pagename=basename($_SERVER['PHP_SELF']); 
?>
<div class="wrapper">
<div class="overlay"></div>
<div class="sidebar-wrapper" data-simplebar="true">
<aside class="sidebar accordion" id="mainAccordion">
<div class="menu-item pb-3 mob-on pe-0">
<div class="menu-icon">
<div class=""><img src="<? if($profile_picture==''){echo "assets/img/user-icon.jpg";}else{ echo "adminln/uploads/profile-images/".$profile_picture;} ?>" width="46px"> </div>

</div>
<span class="menu-text fw-bold"><?=$FullName;?></span><button class="toggle-icon close-btn mob-on-imp">×</button>
</div>
<a class="menu-item <?if($Pagename=='home.php'){ echo "pg-active";}?>" href="home.php" >
<div class="menu-icon">
<i class="fas fa-house" ></i>
</div>
<span class="menu-text"> Home</span>
</a>
<a class="menu-item <?if($Pagename=='marketplace.php' || $Pagename=='view-listing.php'){ echo "pg-active";}?>" href="marketplace.php" >
            <div class="menu-icon">
                <i class="fas fa-users"></i>
            </div>
            <span class="menu-text">Marketplace</span>
        </a>
        <a class="menu-item <?if($Pagename=='manage-swot.php' || $Pagename=='manage-sort-swot.php' || $Pagename=='list-swot.php'){ echo "pg-active";}?>" href="list-swot.php" >
            <div class="menu-icon">
                <i class="fas fa-tasks-alt"></i>
            </div>
            <span class="menu-text">SWOT</span>
        </a>
        <a class="menu-item <?if($Pagename=='list-problems.php' ){ echo "pg-active";}?>" href="list-problems.php" >
            <div class="menu-icon">
                <i class="far fa-calendar-plus"></i>
            </div>
            <span class="menu-text">My Challenges</span>
        </a>
        <a class="menu-item <?if($Pagename=='bulb-on.php' || $Pagename=='add-bulb-on.php'){ echo "pg-active";}?>" href="bulb-on.php" >
            <div class="menu-icon">
                <i class="far fa-lightbulb"></i>
            </div>
            <span class="menu-text">My Ideas</span>
        </a>
         <a class="menu-item <?php if ($Pagename == 'budget-master.php' || $Pagename == 'budget-tracker-entry.php' || $Pagename == 'budget-tracker.php' || $Pagename == 'manage-budget-outstanding.php' || $Pagename =='manage-budget-tracker.php'){ echo "pg-active"; } ?>" data-bs-toggle="collapse"  href="#financeDropdown"  role="button"  aria-expanded="false" aria-controls="financeDropdown" data-bs-parent="#mainAccordion">
        <div class="menu-icon"><i class="fas fa-tasks-alt"></i></div>
        <span class="menu-text">Manage Finance</span>
        <i class="fas fa-chevron-down float-end text-dark"></i>
    </a>
    
    <div class="collapse <?php if ($Pagename == 'budget-master.php' || $Pagename == 'budget-tracker-entry.php' || $Pagename == 'budget-tracker.php' || $Pagename == 'manage-budget-outstanding.php' || $Pagename =='manage-budget-tracker.php') { echo 'show'; } ?>" 
         id="financeDropdown" 
         data-bs-parent="#mainAccordion">
        <a class="menu-item text-dark ps-4 <?php if ($Pagename == 'budget-master.php') { echo 'active-sub'; } ?>" href="budget-master.php"><i class="fas fa-arrow-right"></i>Categories</a>
        <a class="menu-item text-dark ps-4 <?php if ($Pagename == 'budget-tracker-entry.php' || $Pagename =='manage-budget-tracker.php'  || $Pagename == 'manage-budget-outstanding.php') { echo 'active-sub'; } ?>" href="budget-tracker-entry.php"><i class="fas fa-arrow-right"></i>Finance Entry</a>
        <a class="menu-item text-dark ps-4 <?php if ($Pagename == 'budget-tracker.php' ) { echo 'active-sub'; } ?>" href="budget-tracker.php"><i class="fas fa-arrow-right"></i>View Finance</a>
    </div>

    <!-- Point Calculation -->
    <a class="menu-item <?php if ($Pagename == 'add-point.php' || $Pagename == 'list-point.php' || $Pagename == 'view-points.php'){ echo "pg-active"; } ?>" data-bs-toggle="collapse" href="#pointDropdown" role="button" aria-expanded="false" aria-controls="pointDropdown"data-bs-parent="#mainAccordion">
        <div class="menu-icon"><i class="fas fa-hand-holding-heart"></i></div>
        <span class="menu-text">Point Calculation</span>
        <i class="fas fa-chevron-down float-end text-dark"></i>
    </a>
    
    <div class="collapse <?php if ($Pagename == 'add-point.php' || $Pagename == 'list-point.php' || $Pagename == 'view-points.php') { echo 'show'; } ?>" 
         id="pointDropdown" 
         data-bs-parent="#mainAccordion">
        <a class="menu-item text-dark ps-4 <?php if ($Pagename == 'add-point.php') { echo 'active-sub'; } ?>" href="add-point.php"><i class="fas fa-arrow-right"></i>Add Point</a>
        <a class="menu-item text-dark ps-4 <?php if ($Pagename == 'list-point.php' || $Pagename == 'view-points.php') { echo 'active-sub'; } ?>" href="list-point.php"><i class="fas fa-arrow-right"></i>View Daily Point</a>
    </div>

        <a class="menu-item <?if($Pagename=='list-post.php' || $Pagename=='add-post.php'){ echo "pg-active";}?>" href="list-post.php" >
            <div class="menu-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <span class="menu-text">Manage Post</span>
        </a>
        <a class="menu-item <?if($Pagename=='edit-profile.php'){ echo "pg-active";}?>" href="edit-profile.php" >
            <div class="menu-icon">
                <i class="fas fa-user-edit"></i>
            </div>
            <span class="menu-text">Edit Profile</span>
        </a>
        <a class="menu-item <?if($Pagename=='change-password.php'){ echo "pg-active";}?>" href="change-password.php">
            <div class="menu-icon">
                <i class="fas fa-key"></i>
            </div>
            <span class="menu-text">Change Password</span>
        </a>

        <a class="menu-item <?if($Pagename=='logout.php'){ echo "pg-active";}?>" href="logout.php" >
            <div class="menu-icon">
                <i class="fas fa-sign-out"></i>
            </div>
            <span class="menu-text">Logout</span>
        </a>
        </aside>
        </div> </div>
