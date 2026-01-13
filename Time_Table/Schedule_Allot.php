<h4 class="header-title">Schedule allotment</h4>
<div class="single-table">
    <form action="assign.php" method="POST">
        <div class="table-responsive">
            <table class="table table-hover progress-table text-center" id="ScheduleAllot" form="s">
                <thead class="text-uppercase">
                    <tr>
                        <td>
                            <label><b>Assessment</b></label>
                            <?php
							include "../php/Assessment.php";
							?>
                        </td>

                        <td>
                            <label><b>Pick a Date</b></label>
                            <input class="form-control" type="Date" name="start_date" id="start_date">
                        </td>
                        <td>
                            <label><b>Select Session</b></label>
                            <select name="sess" id="sess" class="form-control">
									<option selected disabled hidden>Choose Session</option>
                                    <option value="FN">FN</option>
                                    <option value="AN">AN</option>
                            </select>
                        </td>
                        <td>
                            <label><b>Select Subject Code</b></label>
                            <?php
													include "../assets/db/config.php";
														
														echo '<input list="sublist_course" name="sub" id="sub" class="form-control" autocomplete="off" required>
																<datalist id="sublist_course">';
														 echo '<option>Select</option>';
														 $sql = "SELECT DISTINCT(course_name) ci,er.course_id c 
																	FROM exam_registration er 
																	join course c 
																	on c.course_id=er.course_id 
																	where sess is null and er.type not like 'PRAC%';";
														$result = mysqli_query($conn, $sql);
														while ($row = mysqli_fetch_array($result)) {
														echo '<option value="'.$row['c'].'">'.$row['ci'].'</option>';														
														}
														 echo "</datalist>";
													?>
                        </td>
                    </tr>
                </thead>
            </table>

            <div id="status" name="status"></div>
            <div class="modal-footer">
                <input type="reset" value="Reset" class="btn btn-secondary">

                <button type="submit" name="allot" id="allot" class="btn btn-primary">Allot</button>
            </div>

        </div>
    </form>
</div>




<script>
    $('#sub').change(function(){ 
	        var sess = $('#sess').val(); 
            var start_date = $('#start_date').val();
			var sub = $('#sub').val(); 	 
			var ass = document.querySelector("#ScheduleAllot #ass").value;
           $.ajax({  
                url:"allot.php",  
                method:"POST",  
                data:{sess:sess,start_date:start_date,sub:sub,ass:ass},  
                success:function(response){ 
							//console.log(response);			
                     $('#status').html(response);   
                }  
           });  
      });
</script>