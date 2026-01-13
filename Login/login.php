<?php

session_start();
include "../assets/db/config.php";


if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
    $name=$_POST['username'];
    $pwd=$_POST['password'];
    $sql = "SELECT user_name,role FROM login WHERE user_name='".$name."' AND BINARY password='".$pwd."'";
    $result = $conn->query($sql);
    $row=$result->fetch_assoc();
    if( $result->num_rows ==1) //&& $row['role']=="admin")
	{
	$_SESSION["name"]=$name;
	$_SESSION["role"]=$row['role'];
	header("Location:../index.php?id=1");
	}
    else
	echo "Invalid user Check your entered credentials";
 ?>