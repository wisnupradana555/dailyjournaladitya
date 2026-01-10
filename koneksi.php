<?php
date_default_timezone_set('Asia/Jakarta');
$servername = "sql109.infinityfree.com";
$username = "if0_40861348";
$password = "AdityaWisnu376";
$db = "if0_40861348_dailyjournaladitya"; //nama database
$conn = new mysqli($servername,$username,$password,$db);
if($conn->connect_error){
	die("Connection failed : ".$conn->connect_error);
}
//echo "Connected successfully<hr>";
?>