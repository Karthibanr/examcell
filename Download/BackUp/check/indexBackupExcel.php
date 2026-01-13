<?php
include "../../assets/db/config.php";// Use connection variable as $conn
$tables=array();
$getTableNameSQL="SELECT TABLE_NAME tn
                    FROM INFORMATION_SCHEMA.TABLES
                    WHERE TABLE_TYPE = 'BASE TABLE' AND TABLE_SCHEMA='siet_coe';";
$getTableNameEXE=mysqli_query($conn,$getTableNameSQL);
while($getTableNameRES=mysqli_fetch_array($getTableNameEXE)){
    array_push($tables,$getTableNameRES['tn']);
}
$i=0;
foreach ($tables as $table) {
    $subtable="backupSubmit".$table;
    $i++;
?>
    <form name="<?php echo $subtable; ?>" id="<?php echo $subtable; ?>" action="backupExcelDownload.php" method="GET">
        <input type="text" name="tableName<?php echo $i; ?>" id="tableName<?php echo $i; ?>" value="<?php echo $table; ?>">
    </form>
    <script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
    <script>
    $(document).ready(function() {
        var tableNamej="tableName"+<?php echo $i; ?>;
        var table=document.getElementById(tableNamej).value;
        console.log(table);
        $.ajax({
            url: "backupExcelDownload.php",
            type: "GET",
            data: {'tableName':table},
            success: function(data) {
            console.log('Submitted');
            console.log(data);
            },
            error: function(xhr, err) {
            console.log('Error');
            }
        });
    });
    </script>
<?php
}
?>


