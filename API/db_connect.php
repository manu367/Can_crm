<?php
   class DB_Connect {
   // constructor
   function __construct() {
       }
   // destructor
   function __destruct() {
   // $this->close();
       }
   // Connecting to database
   public function connect() {
   //require_once 'config.php';
   // connecting to mysql
   //$con = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
  // selecting database
   //mysql_select_db(DB_DATABASE);

	   
// 	   $db_user = 'csusr_v3e';
// $db_pass = 'CS@#$123';
// $db_host = 'localhost';
// $db = "crmdemo_v3_e";

$db_user = 'root';
$db_pass = '';
$db_host = 'localhost';
$db = "cancrm_v3";


	$con = mysqli_connect($db_host, $db_user, $db_pass,$db);
   // return database handler
    return $con;
        }
  // Closing database connection
  public function close() {
    mysqli_close();
	     }
    }
	  ?>

