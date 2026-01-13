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
                  <a href="javascript:void(0)" aria-expanded="false"><i class="ti-ruler-pencil"></i><span>During-Assessment</span></a>
                  <ul class="collapse">
				  	 <li><a href="<?php echo $docroot;?>External_Mark">External Mark</a></li>
                   </ul>
               </li>
            </ul>
         </nav>
      </div>
   </div>
</div>