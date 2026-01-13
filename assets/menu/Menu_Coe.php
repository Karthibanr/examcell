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
                  <a href="javascript:void(0)" aria-expanded="false"><i class="ti-mouse"></i><span>Pre-Assessment</span></a>
                  <ul class="collapse">
				  <li><a href="<?php echo $docroot;?>Internal_Attendance_Mark">Internal Mark and Attendance</a></li>
				  <li><a href="<?php echo $docroot;?>Internal_Mode">Internal Mode</a></li>
                     <li><a href="<?php echo $docroot;?>Hallticket">Hall Ticket</a></li>
					 <li><a href="<?php echo $docroot;?>Hall_Allocation">Halls </a></li>
                  </ul>
               </li>
               <li>
                  <a href="javascript:void(0)" aria-expanded="false"><i class="ti-ruler-pencil"></i><span>During-Assessment</span></a>
                  <ul class="collapse">
				     <li><a href="<?php echo $docroot;?>Seating_Arrangement">Seating Arrangement</a></li>
                     <li><a href="<?php echo $docroot;?>Exam_Attendance">Attendance</a></li>
					 <li><a href="<?php echo $docroot;?>Malpractice">Malpractice</a></li>
                     <li><a href="<?php echo $docroot;?>Dummy_Number">Dummy Number</a></li>
					 <li><a href="<?php echo $docroot;?>External_Mark_Admin">External Mark - Admin</a></li>
					 <li><a href="<?php echo $docroot;?>External_Mark">External Marks</a></li>
                     <li><a href="<?php echo $docroot;?>Moderation">Moderation</a></li>
                  </ul>
               </li>
            </ul>
         </nav>
      </div>
   </div>
</div>