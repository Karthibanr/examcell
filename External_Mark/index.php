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
                           <li><a href="../">Home</a></li>
                           <li><span>External Mark Entry</span></li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
            <div class="main-content-inner">
               <div class="row">
                  <div class="col-12 mt-5">
                     <div class="card">
                        <div class="card-body">
                           <h4 class="header-title">External Mark</h4>
                           <div class="single-table">
                              <form action="insert_mark.php" method="POST" target="_blank">
                                 <div class="table-responsive">
                                    <table class="table progress-table text-center">
                                       <tr align= "center">
                                             <td>
                                                <?php include '../php/Assessment.php';?>
                                             </td>
											 <td>
                                                <input list='sublist' name='sub' id="sub" class='form-control' autocomplete="off">
                                                   <datalist id='sublist' >
                                                   </datalist>
                                             </td>
                                          </tr>
                                    </table>
                                    <table class="table progress-table text-center" id="dummy" name="dummy">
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
      <script type="text/javascript" src="External_Mark.js" ></script>
      <?php include "../php/Scripts.php";?>
	   <script>
 function validate(field)
{
    var m1=Number(field.value);
	if(Number.isInteger(m1)){
	if(m1<0 || m1>100){
       alert("Marks should be between 0 to 100");
       field.value="";
       field.focus();
       return false;
	   }
	}
}
</script> 
   </body>
</html>