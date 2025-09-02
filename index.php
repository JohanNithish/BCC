<?
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include "global-values.php";
include "global-functions.php";
extract($_REQUEST);
header("Location:user-login.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>IBC</title>

<link rel="shortcut icon" type="image/x-icon" href="assets/img/logo-impa.jpg">

<link href="assets/css/styles.css" rel="stylesheet">
<link href="assets/css/plugins/font-awesome.css" rel="stylesheet">

</head>

<body>



</body>

</html>