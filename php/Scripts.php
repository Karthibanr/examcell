<?php
   $docroot="";
   if(!isset($_GET['id']))
   {
	   $docroot="../";
   }
?>
<!-- jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- modernizr css -->
<script src="<?php echo $docroot;?>assets/js/vendor/modernizr-2.8.3.min.js"></script>
<!-- Start datatable js -->
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
<script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>
<!-- bootstrap 4 js -->
<script src="<?php echo $docroot;?>assets/js/popper.min.js"></script>
<script src="<?php echo $docroot;?>assets/js/bootstrap.min.js"></script>
<script src="<?php echo $docroot;?>assets/js/owl.carousel.min.js"></script>


<!-- metisMenu -->
<script src="<?php echo $docroot;?>assets/js/metisMenu.min.js"></script>
 
<!-- <script src="https://cdn.jsdelivr.net/npm/metismenu@2.7.9/dist/metisMenu.min.js"></script> -->
<script src="<?php echo $docroot;?>assets/js/jquery.slimscroll.min.js"></script>
<script src="<?php echo $docroot;?>assets/js/jquery.slicknav.min.js"></script>

<!-- others plugins -->
<script src="<?php echo $docroot;?>assets/js/plugins.js"></script>
<script src="<?php echo $docroot;?>assets/js/scripts.js"></script>



