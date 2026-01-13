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
                                    <ul class="breadcrumbs pull-left">
                                        <li><a href="../index.php?id=1"><h5>Home</h5></a></li>
                                        <li><span><h5>Revaluation Mark</h5></span></li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="breadcrumbs pull-right">
                                        <p style="text-align:right">
                                            <h5><?php echo "<b>Logged in as </b>". $_SESSION["role"]; ?></h5></p>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="main-content-inner">
                            <div class="row">
                                  <div class="col-12 mt-5">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="header-title">Revaluation Mark</h4>
                                            <div class="single-table">
                                                <form action="revaluation_mark_update.php" method="POST">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                                            <thead class="text-uppercase">
                                                                <tr align="center">
                                                                    <td>
                                                                        <div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                                                            <?php include '../php/Assessment.php';?>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="dropdown col-lg-12 col-md-4 col-sm-6" name="loadsub" id="loadsub">
                                                                            <select class='form-control' name='sub' id='sub'>

                                                                            </select>
                                                                        </div>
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
                  $('#sub').change(function(){ 
            	  var ass = $('#ass').val();
            	   var c_id=$('#sub').val();
                      $.ajax({  
                            url:"load_student.php",  
                            method:"POST",  
                            data:{ass:ass,c_id:c_id},  
                            success:function(response){ 
                                 $('#studlist').html(response);   
                            }  
                       });  
                  });  
            	  $('#ass').change(function(){ 
            	  var ass = $('#ass').val();
                       $.ajax({  
                            url:"load_Sub.php",  
                            method:"POST",  
                            data:{ass:ass},  
                            success:function(response){ 			
                                 $('#sub').html(response);  
                            }  
                       });  
                  }); 
             });
        </script>
        <script src="../assets/js/popper.min.js"></script>
        <script src="../assets/js/bootstrap.min.js"></script>
        <script src="../assets/js/owl.carousel.min.js"></script>
        <script src="../assets/js/metisMenu.min.js"></script>
        <script src="../assets/js/jquery.slimscroll.min.js"></script>
        <script src="../assets/js/jquery.slicknav.min.js"></script>

        <script src="../assets/js/plugins.js"></script>
        <script src="../assets/js/scripts.js"></script>
    </body>

    </html>
