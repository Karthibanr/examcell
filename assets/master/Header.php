<?php
   $docroot="";
   if(!isset($_GET['id']))
   {
	   $docroot="../";
   }
?>
            <!-- header area start -->
            <div class="header-area">
			<div class="row align-items-center">
                    <!-- nav and search button -->
                    <div class="col-md-10 col-sm-10 clearfix">
                        <div class="nav-btn pull-left">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
						<div class="search-box pull-center">
                            <img  src="<?php echo $docroot;?>assets/images/icon/banner.png" class="rounded mx-auto d-block" width="500">
                        </div>
                       
                    </div>

		 <div class="col-md-2 col-sm-2 clearfix" >
	
		 <ul class="notification-area row align-items-center">
		 	
			   

			<li id="full-view"  >
			<i  class="ti-desktop" style="font-size: 2.50em;">
			</i>
			</li>
			<li id="full-view-exit" class="icon-container">
			<i class="ti-close ">
			</i>
			</li>
				<li class="icon-container pull-right">
                 <a href="<?php echo $docroot;?>Login/logout.php" class="ti-power-off" style="font-size: 1.50em;"></a>
               </li>
		 </ul>
		 </div>

                    <!-- profile info & task notification -->
                    
                </div>
            </div> 

            <!-- header area end -->