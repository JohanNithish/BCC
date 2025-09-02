<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);

$Pagename=basename($_SERVER['PHP_SELF']);

if($_SESSION['UID']=='' ) header('Location:index.php');

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

include 'dilg/cnt/join.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!--favicon-->
  <link rel="icon" href="../assets/img/fav-icon.png" type="image/png" />
     
    <?php include "top-includes.php"; ?>
   </head>
  <body id="body-hidden">
    <? if($Pagename=='add-post.php'){ ?>
  <div class="preloader"  id="preloader" style="display: none;">
  <div class="scene">
    <div class="font-40 fw-normal btn text-white" > <span class="spinner-border spinner-border-sm me-4" role="status" aria-hidden="true"></span>                   Please Wait...</div>
</div>
</div>
<?}?>
  <!--wrapper-->
  <div class="wrapper">
 <?php include "side-bar.php"; ?>
  <?php include "header.php"; ?>
  <div class="page-wrapper">
      <div class="page-content">
           <?php main(); ?>
         </div>
       </div>
      
         <?php include "footer.php"; ?>

      </div>
     
     <?php include "bottom-includes.php"; ?>
   </body>

</html>