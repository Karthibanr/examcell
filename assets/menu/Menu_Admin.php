<?php
   $docroot="";
   if(!isset($_GET['id']))
   {
	   $docroot="../";
   }
?>
<div class="sidebar-menu">
   <div class="sidebar-header">
      <div class="logo">
         <img src="<?php echo $docroot;?>assets/images/icon/logo.png" alt="logo">
      </div>
   </div>
   <div class="main-menu">
      <div class="menu-inner">
         <nav>
            <ul class="metismenu" id="menu">
               <li>
                  <a href="javascript:void(0)" aria-expanded="true"><i class="ti-user"></i><span>Useres</span></a>
                  <ul class="collapse">
                     <li><a href="<?php echo $docroot;?>users">User</a></li>
                  </ul>
               </li>
               
               <li>
                  <a href="javascript:void(0)" aria-expanded="true"><i class="ti-settings"></i><span>Masters</span></a>
                  <ul class="collapse">
			<li><a href="<?php echo $docroot;?>Assessment">Assessment</a></li>
                     <li><a href="<?php echo $docroot;?>Regulation">Regulation</a></li>
                     <li><a href="<?php echo $docroot;?>Batches">Batches</a></li>
                     <li><a href="<?php echo $docroot;?>Degree">Degree</a></li>
                     <li><a href="<?php echo $docroot;?>Branch">Branch</a></li>
                     <li><a href="<?php echo $docroot;?>Course">Courses</a></li>
                     <li><a href="<?php echo $docroot;?>Branch-Course">Branch-Courses</a></li>
                  </ul>
               </li>
               <li>
                  <a href="javascript:void(0)" aria-expanded="false"><i class="ti-id-badge"></i><span>Student Information</span></a>
                  <ul class="collapse">
                     <li><a href="<?php echo $docroot;?>Student_Details">Manage</a></li>
                     <li><a href="<?php echo $docroot;?>Semwise_MarkSheet">Semester wise Mark Sheet</a></li>
                     <li><a href="<?php echo $docroot;?>Consolidated_MarkSheet">Consolidated Mark Sheet</a></li>
		               <li><a href="<?php echo $docroot;?>Transcript_MarkSheet">Transcript</a></li>
                  </ul>
               </li>
               <li>
                  <a href="javascript:void(0)" aria-expanded="false"><i class="ti-mouse"></i><span>Pre-Assessment</span></a>
                  <ul class="collapse">
                     <li><a href="<?php echo $docroot;?>L_Elective">Language Selection</a></li>
		               <li><a href="<?php echo $docroot;?>P_Elective">Professional Elective Selection</a></li>
                     <li><a href="<?php echo $docroot;?>O_Elective">Open Elective Selection</a></li>
                     <li><a href="<?php echo $docroot;?>Internal_Seating_Arrangement">Internal - Seating Arrangement</a></li>
                     <li><a href="<?php echo $docroot;?>Internal_Attendance_Mark">Internal Mark and Attendance</a></li>
	                  <li><a href="<?php echo $docroot;?>Condonation">Condonation List</a></li>
		               <li><a href="<?php echo $docroot;?>Exam_Register">Register for Examination</a></li>
                     <li><a href="<?php echo $docroot;?>Time_Table">Exam Time Table</a></li>
                     <li><a href="<?php echo $docroot;?>Hallticket">Hall Ticket</a></li>
					      <li><a href="<?php echo $docroot;?>Hall_Allocation">Halls </a></li>
                  </ul>
               </li>
               <li>
                  <a href="javascript:void(0)" aria-expanded="false"><i class="ti-ruler-pencil"></i><span>During-Assessment</span></a>
                  <ul class="collapse">
				          <li><a href="<?php echo $docroot;?>Malpractice">Malpractice</a></li>
                     <li><a href="<?php echo $docroot;?>External_Lab_Mark">External Laboratory Mark</a></li>
					 <li><a href="<?php echo $docroot;?>Internal_Mode">Internal Mode</a></li>
                     <li><a href="<?php echo $docroot;?>Seating_Arrangement">Seating Arrangement</a></li>
                     <li><a href="<?php echo $docroot;?>Exam_Attendance">Attendance</a></li>
                     <li><a href="<?php echo $docroot;?>Dummy_Number">Dummy Number</a></li>
                     <li><a href="<?php echo $docroot;?>External_Mark">External Marks</a></li>
				<li><a href="<?php echo $docroot;?>External_Mark_Admin">External Mark - Admin</a></li>
                     <li><a href="<?php echo $docroot;?>Final_Marks">Final Marks</a></li>
                     <li><a href="<?php echo $docroot;?>Moderation">Moderation</a></li>
                  </ul>
               </li>
               <li>
                  <a href="javascript:void(0)" aria-expanded="false"><i class="ti-bookmark-alt"></i><span>Post-Assessment</span></a>
                  <ul class="collapse">
                     <li><a href="<?php echo $docroot;?>Assessment_Result_data">Result - Download </a></li>			
                     <li><a href="<?php echo $docroot;?>Result_Publication">Revaluation Result - Download </a></li>			
		                <li><a href="<?php echo $docroot;?>Relative_Grading">Relative Grading</a></li>
                     <li><a href="<?php echo $docroot;?>Revaluation_Script">Apply for Revaluation Script </a></li>
                     <li><a href="<?php echo $docroot;?>Revaluation_Evaluate">Apply for Revaluation Valuation </a></li>
                     <li><a href="<?php echo $docroot;?>Revaluation_Mark">Revalution Mark Entry </a></li>
			            <li><a href="<?php echo $docroot;?>Data_Migrate">Data Migrate </a></li>
			
                  </ul>
               </li>
               <li>
                  <a href="javascript:void(0)" aria-expanded="false"><i class="ti-bar-chart"></i><span>Report</span></a>
                  <ul class="collapse">
		     <li><a href="<?php echo $docroot.'Report/pre_assessment_index.php';?>">Pre-Assessment Report</a></li>
		     <li><a href="<?php echo $docroot.'Report/post_assessment_index.php';?>">Post-Assessment Report</a></li>
                 <li><a href="<?php echo $docroot.'Report/ConsolidatedResult_index.php';?>">Consolidated Result</a></li>
                    <li><a href="<?php echo $docroot;?>Batchwise_Arrear">Arrear List</a></li>
                    <li><a href="<?php echo $docroot.'Report/Result_Processing_index.php';?>">Result Processing</a></li>
		    <li><a href="<?php echo $docroot;?>Degree_List">Degree List</a></li> 
		    <!-- <li><a href="<?php echo $docroot;?>Consolidated_Temp">Consolidated List(Preview)</a></li> -->
                  </ul>
               </li>
            </ul>
         </nav>
      </div>
   </div>
</div>