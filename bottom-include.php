<?
$points=$_SESSION['points'];
if($points==0 && $user_created!=$currentdate){
$yesterday = date('Y-m-d', strtotime('-1 day'));
$sel_yesterday = mysqli_query($conn, "select points from daily_point where mobile='$user_mobile' and date = '$currentdate'");
// $sel_yesterday = mysqli_query($conn, "select points from daily_point where mobile='$user_mobile' and date = '$yesterday'");
$check_count=mysqli_num_rows($sel_yesterday);
if($check_count==0){?>

<div class="modal fade show d-block" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-modal="true" role="dialog" >
  <div class="modal-dialog h-center my-0">
    <div class="modal-content">
      <div class="modal-header justify-content-center flex-wrap bg-danger">
        <div class="w-100 text-center text-white"><i class="fa fa-exclamation-triangle h1"></i></div>
        <h5 class="modal-title text-white" id="exampleModalLabel">Warning!</h5>
      </div>
      <div class="modal-body text-center">
       You have not completed your points for today.
       <div class="mt-3">
       <a href="home.php?act=points" class="btn btn-danger mx-auto">Close</a>
       </div>
      </div>



    </div>
  </div>
</div>
<div class="modal-backdrop fade show"></div>
<script type="text/javascript">
document.body.classList.add('modal-noscroll');
</script>


<?} }?>