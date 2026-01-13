<?php
	//ini_set('output_buffering', 40960);
	//ini_set('post_max_size',80);
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
	$host='localhost';
	$username='root';
	// $password='2727$!3T714o';
	$password='';
	$maindb='siet_coe_new';
	$backupdb='archive_siet';	
	$conn = mysqli_connect($host,$username,$password,$maindb);
	//$conn = mysqli_connect('localhost', 'sammy', 'password');
	$back = mysqli_connect($host,$username, $password,$backupdb);
	$photo="D:/Photos/";
	$hallTicket="D:/Hallticket/";
	$Hall_Allocation="D:/Hall_Allocation/";
	$Attendance="D:/Attendance/";
	$Time_Table="D:/Time_Table/";
	$External_Mark="D:/External_Mark/";
	$Malpractice="D:/Malpractice/";
?>
