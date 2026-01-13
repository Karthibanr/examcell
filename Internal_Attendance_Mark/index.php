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
                                <li><a href="../index.php?id=1"><h5>Home</h5></a></li>
								<li><span><h5>Internal Mark and Attendance</h5></span></li>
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
                                <h4 class="header-title">Internal Mark and Attendance</h4>
								 
                                <div class="single-table">
								<form action="insert_mark_Att.php" method="POST">
                                    <div class="table-responsive">
									
									
                                        <table class="table table-hover progress-table text-center" id="myTable" form="s">
                                            <thead class="text-uppercase">
											<tr align= "center">
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													<?php
													include "../php/Assessment.php";
													?>
												</div>
												</td>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													<?php 
													include "../php/Batch.php";
													?>
										  	
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
													
													<?php
													include "../php/Degree_Branch.php";
													?>
										  	
												</div>
												</td>
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
												<select class="form-control" name="sem" id="sem" required >
												
												</div>
												</td>
												
													
													
												<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6">
												<select class="form-control" name="sub" id="sub" required >
					                      <option selected disabled hidden>Select Subject</option>
													</div>	
												</td>
											<td>
												<div class="dropdown col-lg-12 col-md-4 col-sm-6" name="toc" id="toc">
												
												
													</div>	
												</td>

											</tr>
											</table>
											
											<table class="table table-hover progress-table text-center" id="myTable" form="s">
											<div class="dropdown col-lg-12 col-md-4 col-sm-6">
                                           <tbody align= "center" id="studlist">
										    
											
                                            </tbody>
                                        </table>
										
										<div class="modal-footer">
                                                <button type="button" class="btn btn-danger" onclick="confirmDeleteAll()">
													Delete All Marks
												</button>
                                                <button type="submit" name="save" id="update" class="btn btn-primary" >Save</button>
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
    </div>
  
 <script>
 function validate(field)
{
    var m1 = Number(field.value);
    var ciatcount = Number(document.getElementById("ciatcount").value);
	var ciatcolcount=Number(document.getElementById("ciatnumcolumn").value);
	// alert(ciatcolcount)
	// alert(typeof ciatcolcount)
	
    if (isNaN(m1)) {
        alert("Theory-Enter only numeric marks");
        field.value = "";
        field.focus();
        return false;
    }

    if (m1 < 0 || m1 > 100) {
        alert("Theory-Marks should be between 0 and 100");
        field.value = "";
        field.focus();
        return false;
    }

    if (ciatcount <= 0) {
        alert("Invalid CIAT count");
        return false;
    }

    var id = field.id;          // example: v_12_2
    var temp = id.split("_");   // ["v", "12", "2"]
	var sum = 0;

	
	
    if (temp[2] % 2 == 0) {
        // EVEN columns - Marks column

        for (var i = 2; i < ciatcolcount-3; i += 2) {
			
            var val = document.getElementById('v_' + temp[1] + '_' + i).value;
            sum += Number(val || 0);
        }
        document.getElementById('v_' + temp[1] + '_'+(ciatcolcount-1)).value =
            Math.round(sum / ciatcount);
    } else {
        // ODD columns - Attendance Column
        for (var i = 1; i < ciatcolcount-3; i += 2) {
			
            var val = document.getElementById('v_' + temp[1] + '_' + i).value;
            sum += Number(val || 0);
        }
        document.getElementById('v_' + temp[1] + '_'+(ciatcolcount-2)).value =
            Math.round(sum / ciatcount);
    }

    return true;
}

function confirmDeleteAll() {

    if (!confirm(
        "Are you sure you want to delete ALL marks for the selected assessment?\n" +
        "This action cannot be undone.\n"+
		"For Blended or Embeded Subjects both Lab and Theory wil be deleted."
    )) {
        return;
    }

    var form = document.createElement("form");
    form.method = "POST";
    form.action = "delete_all_marks.php";

    const fields = {
        ass: document.getElementById("ass").value,
		batch: document.getElementById("batch").value,
		branch: document.getElementById("branch").value,
        sub: document.getElementById("sub").value,
    };

    // Debug check (optional)
    // alert("ctype = " + fields.ctype);

    for (const key in fields) {
        let input = document.createElement("input");
        input.type = "hidden";
        input.id = key;
        input.name = key;
        input.value = fields[key];
        form.appendChild(input);
    }

    document.body.appendChild(form);
    form.submit();
}






// function validate_emb_lab(field)
// {
// 	var ciatcount = Number(document.getElementById("ciatcount").value);
//     var m1=Number(field.value);
// 	if(Number.isInteger(m1)){
	
//     if(m1<0 || m1>100)
//     {
//        alert("Marks should be between 0 to 100");
//        field.value="";
//        field.focus();
//        return false;
//     }
//     else
//     {
// 		var id=field.id;
// 		var temp=id.split("_");
// 		if(temp[2] %2 ==0)
// 		{
// 			var sum=0;
// 			for(var i=2;i<8;i=i+2){
// 				sum+=Number(document.getElementById('v_'+temp[1]+'_'+i).value);
// 			}
// 		document.getElementById('v_'+temp[1]+'_8').value=Math.round(sum / ciatcount);
// 		}
// 		else{
// 			var sum=0;
// 			for(var i=1;i<7;i=i+2){
// 				sum+=Number(document.getElementById('v_'+temp[1]+'_'+i).value);
// 			}
// 			document.getElementById('v_'+temp[1]+'_7').value=Math.round(sum / ciatcount);
// 		}
//        return true;
//     }
// }
// else
// {
// 	alert("Enter only the Mark in Numbers");
//        field.value="";
//        field.focus();
//        return false;
// }
// }
// 
//  function validateLab(field)
// {
//     var m1=Number(field.value);
	
//     if(m1<0 || m1>100)
//     {
//        alert("Marks should be between 0 to 100");
//        field.value="";
//        field.focus();
//        return false;
//     }
//     else
//     {
// 		var id=field.id;
// 		var temp=id.split("_");
// 		if(temp[2] %2 ==0)
// 		{
// 			var val=Number(document.getElementById('v_'+temp[1]+'_2').value);
// 			document.getElementById('v_'+temp[1]+'_4').value=Math.round(val);
// 		}
// 		else{
// 			var val=Number(document.getElementById('v_'+temp[1]+'_1').value);
// 			document.getElementById('v_'+temp[1]+'_3').value=Math.round(val);
// 		}
//        return true;
//     }
// }



</script> 
  <?php include "../php/Scripts.php";?>
</body>
 <script type="text/javascript" src="Internal_Attendance_Mark.js" ></script>
</html>
