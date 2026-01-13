<?php 
   include "../assets/db/config.php";
   session_start();
   if(!isset($_SESSION["name"]))
   {
   	header("Location:../Login/login.html");
   }
   if ($conn->connect_error){
   		die("Connection failed: " . $conn->connect_error);
   }
   ?>
<!doctype html>
<html class="no-js" lang="en">
   <head>
      <?php include "../php/CSS.php";?>
   </head>
   <body>
      <div id="preloader">
         <div class="loader"></div>
      </div>
      <div class="page-container">
         <?php include "../php/Menu.php";?> 
         <div class="main-content">
            <?php include "../assets/master/Header.php";?>
            <div class="page-title-area">
               <div class="row align-items-center">
                  <div class="col-sm-6">
                     <div class="breadcrumbs-area clearfix">
                        <ul class="breadcrumbs pull-left">
                           <li><a href="#">Home</a></li>
                           <li><span>Revaluation Script</span></li>
                        </ul>
                     </div>
                  </div>
                  <div class="col-sm-6">
                  </div>
               </div>
            </div>
            <div class="main-content-inner">
               <div class="row">
                  <div class="col-12 mt-5">
                     <div class="card">
                        <div class="card-body">
                           <h4 class="header-title">Apply Revaluation Script</h4>
                           <div class="single-table">
                              <form action="revaluation_script_insert.php" method="POST">
                                 <div class="table-responsive">
                                    <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                       <thead class="text-uppercase">
                                          <tr align= "center">
                                             <td>
                                                <div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                                   <?php include '../php/Assessment.php';?>
                                                </div>
                                             </td>
                                             <td>
                                                <input class="form-control" name="reg" id="reg" placeholder="Enter the Register number">
                                             </td>
                                          </tr>
                                    </table>
                                    <div class="dropdown col-lg-12 col-md-4 col-sm-6" id="studlist">
                                    </div>
                              </form>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <footer>
               <?php include "../assets/master/Footer.php";?>
            </footer>
         </div>
      </div>
      <script src="../assets/js/vendor/jquery-2.2.4.min.js"></script>
      <script>
         $(document).ready(function(){  
               $('#reg').change(function(){ 
         	  var ass = $('#ass').val();
         	   var reg=$('#reg').val();	   
                    $.ajax({  
                         url:"load_Student.php", 
                         method:"POST",  
                         data:{ass:ass,reg:reg},  
                         success:function(response){ 
         										
                              $('#studlist').html(response);  
         					 
                         }  
         				
                    });  
               });  
          });  
         	 
          
          
      </script>
      <!-- bootstrap 4 js -->
      <script src="../assets/js/popper.min.js"></script>
      <script src="../assets/js/bootstrap.min.js"></script>
      <script src="../assets/js/owl.carousel.min.js"></script>
      <script src="../assets/js/metisMenu.min.js"></script>
      <script src="../assets/js/jquery.slimscroll.min.js"></script>
      <script src="../assets/js/jquery.slicknav.min.js"></script>
      <!-- others plugins -->
      <script src="../assets/js/plugins.js"></script>
      <script src="../assets/js/scripts.js"></script>
   </body>
</html>