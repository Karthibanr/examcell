<?php
include "../assets/db/config.php";
$output='';
$i=1;
//echo $_POST['reg_500'];
if (isset($_POST['update'])) {
    $ass   = $_POST['ass'];
    $total = $_POST['total'];
    $sub   = $_POST['sub'];
    $date  = $_POST['start_date'];
    $sess  = $_POST['sess'];
    
    for ($i = 1; $i <= $total; $i++) {
        if (isset($_POST['s_' . $i]))
            $att = 1;
        else
            $att = 0;
        if (isset($_POST['m_' . $i]))
            $mp = 1;
        else
            $mp = 0;
        $upsql = "select * from external_att 
					where course_id='$sub' and assessment_id='$ass' and 
					register_no='" . $_POST['reg_' . $i] . "'";
	//echo $upsql;
        $upexe = mysqli_query($conn, $upsql);
        if ($upexe->num_rows > 0) {
            $sqlins = "update external_att 
                            set attendance='$att',malpractice='$mp'
                            where register_no='" . $_POST['reg_' . $i] . "' 
			    and course_id='$sub' and assessment_id='$ass'";
		//echo $sqlins;
            mysqli_query($conn, $sqlins);
            //Prsent to AB after dummy generation
            if ($att == 0) {
                $delsql = "delete from dummy_number 
                            where register_no='" . $_POST['reg_' . $i] . "' 
                            and course_id='$sub' and assessment_id='$ass'";
                mysqli_query($conn, $delsql);
            }
        } else {
            
            $sqlins = "INSERT INTO `external_att`
                        (`register_no`, `course_id`, `Date_of_exam`, `attendance`, `assessment_id`, `Sess`,`malpractice`) 
                        VALUES 
			('" . $_POST['reg_' . $i] . "','$sub','$date','$att','$ass','$sess','$mp')";
		//echo $sqlins;
            mysqli_query($conn, $sqlins);
        }

    }
    if($i>$total){
		       $output.= "<script>
                    alert('Attendance Saved Successfully');
                    window.location.href='index.php';
                    </script>";
	}
}
echo $output;
?>  
