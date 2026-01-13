<?php

include "../assets/db/config.php";
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

if(isset($_POST["Export"])) {  
    $ass = $_POST['ass'];
    
    // Initialize PhpSpreadsheet object ONCE, outside the loops
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Set the header of the sheet
    $sheet->setCellValue('A1', 'SL.No');
    $sheet->setCellValue('B1', 'Register No.');
    $sheet->setCellValue('C1', 'Name of the Candidate');
    $sheet->setCellValue('D1', 'Degree');
    $sheet->setCellValue('E1', 'Branch');
    $sheet->setCellValue('F1', 'CGPA');
    $sheet->setCellValue('G1', 'Attempt');
    $sheet->setCellValue('H1', 'Classification');
    $sheet->setCellValue('I1', 'Gender');
    $sheet->setCellValue('J1', 'Aadhar');
    $sheet->setCellValue('K1', 'Regulation');
    $sheet->setCellValue('L1', 'DOB');
    $sheet->setCellValue('M1', 'Photo');
    
    // Start row for actual data
    $row = 2;
    $sno = 1;
    
    // Eligible students registerNumber by comparing final_assessment table against passedout from student details to award degree
    $degreesql = "SELECT DISTINCT (register_no) regno,
                    UPPER(CONCAT(first_name, CONCAT(' ', last_name))) fn,
                    CONCAT(p.programme_name, CONCAT('-', b.branch_name)) pb,
                    sd.gender g, sd.aadhaar_no ano,
                    RIGHT(r.regulation_name, 4) regul,
                    r.regulation_id rid, sd.branch_id, sd.batch,
                    sd.dob, sd.photo
                  FROM student_details sd
                    JOIN regulation r ON r.regulation_id = sd.regulation_id
                    JOIN branch b ON b.branch_id = sd.branch_id
                    JOIN programme p ON p.programme_id = b.programme_id
                  WHERE register_no IN 
                    (
                      SELECT register_no FROM `student_details` 
                      WHERE status LIKE '%passed%' 
                      AND register_no NOT IN 
                        (
                          SELECT DISTINCT(register_no) 
                          FROM final_assessment 
                          WHERE register_no IN 
                            (SELECT register_no FROM `student_details` WHERE status LIKE '%passed%')
                        )
                    )
                    AND status LIKE '%passed%' 
                  ORDER BY register_no;";

    $degreeexe = mysqli_query($conn, $degreesql);
    
    while($degreeres = mysqli_fetch_array($degreeexe)) {
        $conssql = "SELECT register_no FROM consolidated c
                      JOIN assessment a ON a.assessment_id = c.assessment_id
                      WHERE register_no = '".$degreeres["regno"]."' 
                      GROUP BY register_no
                      HAVING MAX(assessment_order) =
                        (SELECT assessment_order FROM assessment 
                         WHERE assessment_id = $ass);";
        
        $consqlexe = mysqli_query($conn, $conssql);
        
        if(mysqli_num_rows($consqlexe) > 0) {
            $batcharray = array();
            $regarray = array();
            array_push($batcharray, $degreeres["batch"]);
            array_push($regarray, $degreeres["regno"]);

            $rid = $degreeres["rid"];
            $regnum = $degreeres["regno"];
            
            // Set basic student info
            $sheet->setCellValue('A' . $row, $sno);
            $sheet->setCellValue('B' . $row, $regnum);
            $sheet->setCellValue('C' . $row, $degreeres["fn"]);
            
            list($degree, $branch) = explode('-', $degreeres["pb"], 2);
            $sheet->setCellValue('D' . $row, $degree);
            $sheet->setCellValue('E' . $row, $branch);

            // Get the batch and old_regNum for debarred students 
            $debarBatchsql = 'SELECT batch, register_no nreg FROM student_details
                              WHERE Old_New_regno = "' . $degreeres["regno"] . '" 
                              AND status LIKE "%debarred%";';
            $debarBatchexe = mysqli_query($conn, $debarBatchsql);
            
            if(mysqli_num_rows($debarBatchexe) > 0) {
                while($debarBatchres = mysqli_fetch_array($debarBatchexe)) {
                    array_push($regarray, $debarBatchres["nreg"]);
                    array_push($batcharray, $debarBatchres["batch"]);
                }
            }

            // Attempt history check
            $atptsql = "SELECT c.course_id, COUNT(c.register_no)
                        FROM consolidated c 
                        WHERE c.register_no = '".$degreeres["regno"]."'
                        GROUP BY course_id
                        HAVING COUNT(register_no) > 1;";
            $atptexe = mysqli_query($conn, $atptsql);
            
            $atpt = (mysqli_num_rows($atptexe) > 0) ? "YES" : "NO";

            // Calculating CGPA and attempt (No history or Not)
            $atptcgpasql = "SELECT DISTINCT c.register_no, 
                                    SUM(g.grade_value), SUM(co.credits),
                                    SUM(co.credits * g.grade_value) / SUM(co.credits) cgpa
                             FROM `consolidated` c 
                             JOIN course co ON co.course_id = c.course_id 
                             JOIN grade g ON g.grade_id = c.grade_id
                             JOIN branch_course bc ON c.course_id = bc.course_id
                             WHERE c.register_no IN (" . implode(',', $regarray) . ")
                             AND g.grade_value != 0 
                             AND bc.branch_id = '" . $degreeres['branch_id'] . "'
                             AND bc.batch_code IN (" . implode(',', $batcharray) . ") 
                             GROUP BY c.register_no;";
            $atptcgpaexe = mysqli_query($conn, $atptcgpasql);

            // Process CGPA data
            if($atptcgpares = mysqli_fetch_array($atptcgpaexe)) { 
                $cgpa = $atptcgpares["cgpa"];
                if (is_null($cgpa) != 1) {
                    $cgpa = round($cgpa, 2);

                    $asscount = "SELECT count(distinct assessment_id) caid
                                 FROM consolidated
                                 WHERE register_no = '".$degreeres['regno']."'
                                 GROUP BY register_no";
                    $assexe = mysqli_query($conn, $asscount);
                    $assres = mysqli_fetch_row($assexe);

                    // Class Classification based on regulation, attempt, and CGPA
                    $cgpasql = "SELECT UPPER(deg_classification) 
                                FROM degree_classification
                                WHERE regulation_id = $rid 
                                  AND attempts = '$atpt' 
                                  AND no_of_assId >= $assres[0]   
                                  AND min_cgpa <= '$cgpa' 
                                  AND max_cgpa > '$cgpa'";
                    $cgpaexe = mysqli_query($conn, $cgpasql);
                    $classification = mysqli_num_rows($cgpaexe) > 0 ? mysqli_fetch_row($cgpaexe)[0] : 'SECOND CLASS';
                    
                    // Set CGPA values in the Excel sheet
                    $sheet->setCellValue('F' . $row, $cgpa);
                    $sheet->setCellValue('G' . $row, $atpt);
                    $sheet->setCellValue('H' . $row, $classification);
                } else {
                    $sheet->setCellValue('F' . $row, '');
                    $sheet->setCellValue('G' . $row, '');
                    $sheet->setCellValue('H' . $row, '');
                }
            } else {
                // No CGPA data found
                $sheet->setCellValue('F' . $row, '');
                $sheet->setCellValue('G' . $row, '');
                $sheet->setCellValue('H' . $row, '');
            }

            // Add the other columns to the sheet
            $sheet->setCellValue('I' . $row, $degreeres["g"]);
            $sheet->setCellValue('J' . $row, $degreeres["ano"]);
            $sheet->setCellValue('K' . $row, $degreeres["regul"]);

            // Format DOB as DD-MM-YYYY
            $dob = date('d-m-Y', strtotime($degreeres["dob"]));
            $sheet->setCellValue('L' . $row, $dob);

            // Add photo to the Excel file
            // $photoPath = "../Photos/" . $degreeres["photo"];
            // if (file_exists($photoPath)) {
            //     try {
            //         // Create a new drawing object
            //         $drawing = new Drawing();
            //         $drawing->setName('Photo');
            //         $drawing->setDescription('Student Photo');
            //         $drawing->setPath($photoPath); // Path to the image
            //         $drawing->setCoordinates('M' . $row); // Position in Excel sheet
            //         $drawing->setWidth(50); // Optional: width of the image
            //         $drawing->setHeight(50); // Optional: height of the image
            //         $drawing->setWorksheet($sheet); // Add the image to the worksheet
            //     } catch (Exception $e) {
            //         // If image loading fails, just put the filename
            //         $sheet->setCellValue('M' . $row, $degreeres["photo"]);
            //     }
            // } else {
            //     $sheet->setCellValue('M' . $row, $degreeres["photo"]);
            // }

            $row++; // Move to the next row
            $sno++; // Increment serial number
        }
    } // End of the while loop fetching student data
    
    // ONLY AFTER processing all students, generate and output the Excel file
    // Set headers to force Excel download
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment;filename=\"degree_eligible_list_" . $ass . "_" . date("d-m-Y") . ".xlsx\"");
    header("Cache-Control: max-age=0");

    // Write the spreadsheet to the output buffer
    $writer = new Xlsx($spreadsheet);
    // ob_end_clean();
    $writer->save('php://output');
    exit();
    
} // End of the if(isset($_POST["Export"])) block

?>