<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK){
        $database = $_POST['database_restore_name'];
        $user = 'root';
        $pass = 'password';
        $host = 'localhost';
        //$dir = dirname(__FILE__) . '/dump.sql';

        //move file
        $uploadedFile  = $_FILES['file']['tmp_name'];
        //move_uploaded_file($uploadedFile, $dir);

        echo "<h3>Backing up database to `<code>{$uploadedFile}</code>`</h3>";

        // Create the database
        $createDB = "mysql --user={$user} --password={$pass} --host={$host} -e \"CREATE DATABASE {$database}\"";
        exec($createDB);

        // Restore database
        exec("mysql --user={$user} --password={$pass} --host={$host} {$database}  < $uploadedFile 2>&1");
    } else {
        echo "Error uploading file.";
    }
?>
