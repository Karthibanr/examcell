<?php 
   include "../assets/db/config.php";
   session_start();
   if(!isset($_SESSION["name"]))
   {
   	header("Location:../Login/login.html");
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
                           <li><a href="../index.php?id=1"><h5>Home</h5></a></li>
                           <li><span>Dummy Number</span></li>
                        </ul>
                     </div>
                  </div>
				  				  <div class="col-sm-6">
				      <ul class="breadcrumbs pull-right">
                     <p style="text-align:right"><h5><?php echo "<b>Logged in as </b>". $_SESSION["role"]; ?></h5></p>
                  </ul>
				  </div>
               </div>
            </div>
            <div class="main-content-inner">
               <div class="row">
                  <div class="col-12 mt-5">
                     <div class="card">
                        <div class="card-body">
                           <h4 class="header-title">Allot Dummy Number</h4>
                           <div class="single-table">
                              <form action="insert_dummy.php" method="POST" target="_blank">
                                 <div class="table-responsive">
                                    <table class="table progress-table text-center">
                                       <tr align= "center">
                                             <td>
                                                <div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                                   <?php include '../php/Assessment.php';?>
                                                </div>
                                             </td>
                                             <td>
                                                <div><input class="form-control" type="Date" name="start_date" id="start_date"></div>
                                             </td>
                                             <td>
                                                <div>
                                                   <select name="sess" id="sess" class="form-control">
                                                      <option value="0">Choose Session</option>
                                                      <option value="FN" >FN</option>
                                                      <option value="AN">AN</option>
                                                   </select>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                                   <select class="form-control" name="sub" id="sub" required >
												   </select>
                                                </div>
                                             </td>
                                          </tr>
                                    </table>
                                    <table class="table table-hover progress-table text-center" id="dummy" name="dummy">
                                    </table>
                                    <div class="modal-footer">
                                       <button type="submit" name="save" id="save" class="btn btn-primary" >Save & Download</button>
                                    </div>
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
      <script type="text/javascript" src="Dummy.js" ></script>
      <?php include "../php/Scripts.php";?>
   </body>
</html>