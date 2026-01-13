<?php
   $docroot="";
   if(!isset($_GET['id']))
   {
	   $docroot="../";
   }
	if ($_SESSION["role"] == 'admin')
	include $docroot."assets/menu/Menu_Admin.php";
	else if ($_SESSION["role"] == 'Coe')
	include $docroot."assets/menu/Menu_Coe.php";
	else if ($_SESSION["role"] == 'Evaluator')
	include $docroot."assets/menu/Menu_Evaluator.php";
	else if ($_SESSION["role"] == 'Staff')
	include $docroot."assets/menu/Menu_Staff.php";
	else if ($_SESSION["role"] == 'FA')
	include $docroot."assets/menu/Menu_FA.php";
	else if ($_SESSION["role"] == 'Faculty')
	include $docroot."assets/menu/Menu_Faculty.php";
?>
