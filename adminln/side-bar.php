<?
$Pagename=basename($_SERVER['PHP_SELF']); 
?>
  <div class="sidebar-wrapper" data-simplebar="true">
			<div class="sidebar-header" >
				<div class="txt-cnt" style="margin: 0 auto;">
				<a href="home.php" class="logotitle text-center"><img src="../assets/img/logo.png" width="120px"></a>
				</div>
				
				<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
				</div>
			</div>
			<!--navigation-->
			<ul class="metismenu" id="menu">
				<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
					<a href="home.php">
						<div class="parent-icon"><i class='bx bx-home-circle'></i>
						</div>
						<div class="menu-title">Dashboard</div>
					</a>
				</li>
				<li class="<? if($Pagename=='list-business.php') { ?>mm-active<? } ?>">
					<a href="list-business.php">
						<div class="parent-icon"><i class="bx bxs-business"></i>
						</div>
						<div class="menu-title">Manage Business</div>
					</a>
				</li>
				<li class="<? if($Pagename=='list-users.php' || $Pagename=='view-users.php') { ?>mm-active<? } ?>">
					<a href="list-users.php">
						<div class="parent-icon"><i class="bx bx-user"></i>
						</div>
						<div class="menu-title">Manage All Users</div>
					</a>
				</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-donate-heart"></i>
</div>
<div class="menu-title">Manage User Points</div>
</a>
<ul>
<li class="<? if($Pagename=='manage-points.php') { ?>mm-active<? } ?>"> <a href="manage-points.php"><i class="bx bx-right-arrow-alt"></i>Add Points</a>
</li>
<li class="<? if($Pagename=='list-user-points.php') { ?>mm-active<? } ?>"> <a href="list-user-points.php"><i class="bx bx-right-arrow-alt"></i>List User-wise</a></li>
<li class="<? if($Pagename=='list-date-points.php') { ?>mm-active<? } ?>"> <a href="list-date-points.php"><i class="bx bx-right-arrow-alt"></i>List Date-wise</a></li>
</ul>
</li>



				<li class="<? if($Pagename=='list-commands.php') { ?>mm-active<? } ?>">
					<a href="list-commands.php">
						<div class="parent-icon"><i class="bx bx-comment"></i>
						</div>
						<div class="menu-title">Manage Comments</div>
					</a>
				</li>
				
	

				<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-gallery"></i>
</div>
<div class="menu-title">Manage Post</div>
</a>
<ul>
<li class="<? if($Pagename=='add-post.php') { ?>mm-active<? } ?>"> <a href="add-post.php"><i class="bx bx-right-arrow-alt"></i>Add Post</a>
</li>
<li class="<? if($Pagename=='list-post.php' || $Pagename=='view-post.php') { ?>mm-active<? } ?>"> <a href="list-post.php"><i class="bx bx-right-arrow-alt"></i>List Post</a></li>
</ul>
</li>



				<li>
					<a href="change-password.php">
						<div class="parent-icon"><i class="lni lni-keyword-research"></i>
						</div>
						<div class="menu-title">Change Password</div>
					</a>
				</li>
				
				<li>
					<a href="logout.php">
						<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
						</div>
						<div class="menu-title">Logout</div>
					</a>
				</li>
			</ul>
			<!--end navigation-->
		</div>