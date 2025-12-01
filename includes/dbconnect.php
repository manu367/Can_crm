<?php
$db_user = 'root';
$db_pass = '';
$db_host = 'localhost';
$db = "cancrm_v3";
$link1 = mysqli_connect($db_host, $db_user, $db_pass,$db);
if (!$link1) {
    echo "Error in connecting DB: " . mysqli_connect_error();
	exit();
}
/*			##############################	TIME Diffrence US to INDIA		####################*/
$time_zone=time() + 0;	
date_default_timezone_set ("Asia/Calcutta");
/*			##############################	TIME Diffrence US to INDIA		####################*/
require_once($_SERVER['DOCUMENT_ROOT']."/v3_e/security/backend.php");
?>
