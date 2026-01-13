<?php 
   include "../assets/db/config.php";// Use connection variable as $conn
   session_start();
   if(!isset($_SESSION["name"]))
   {
	header("Location:../Login/login.html");
   }
?>

<html class="no-js" lang="en">
      <head>
      <?php include "../php/CSS.php";?>
      <script src="https://code.jquery.com/jquery-1.10.2.js"></script>
    <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/themes/smoothness/jquery-ui.css">
    <script>
      $(function() {
        $("#tabswitch").tabs();
      });
    </script>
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
                     <li><a href="#">Malpractice</a></li>
                  </ul>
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
              <div class="table-responsive" id="tabswitch">
                <ul class="nav nav-tabs">
                  <li class="nav-item"><a class="nav-link" href="#form_download" id="form_download_tab">Malpractice Form Download</a></li>
                  <li class="nav-item"><a class="nav-link" href="#action_taken" id="action_taken_tab">Malpractice - Action Taken</a></li>
                </ul>
                <div class="card">
                  <div id="form_download"> <?php include "Malpracticeform_down.php";?></div>
                  <div id="action_taken"> <?php include "Malpractice_Action.php";?></div>
                </div>
                <div class="card-body" id="load"></div>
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
   
   <script type="text/javascript" src="Course.js" ></script>
<?php include "../php/Scripts.php";?>
   </body>
</html>