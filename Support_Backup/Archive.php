<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    //echo "HI";
    // Main COE Database
 /* $database = 'siet_coe';
    $user = 'sammy';
    $pass = 'password';
    $host = 'localhost';
    $backupFilename = 'dump.sql';*/
    try{
//    exec("mysqldump --user={$user} --password={$pass} --host={$host} {$database} --result-file={$backupFilename} 2>&1", $output);
		exec("mysqldump -u root --password=password  archive_siet -r dump.sql");
    }
    catch (Exception $e) {
        echo 'mysqldump-php error: ' . $e->getMessage();
    }
    //echo "Hello";
   $file_path = 'dump.sql';
   $file_name = date("jS F Y h:i:s A").'_ArchiveCOE.sql';
   header('Content-Type: application/pdf');
  header('Content-Disposition: attachment; filename="' . $file_name . '"');
  readfile($file_path);
 unlink($file_path);

?>


