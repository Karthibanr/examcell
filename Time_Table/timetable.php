<?php include "../assets/db/config.php";?>
    <h4 class="header-title">Time table - Change</h4>
    <div class="single-table">
        <form action="Change_Schedule.php" method="POST">
            <div class="table-responsive">
                <table class="table table-hover progress-table text-center changeTable">
                    <tbody class="text-uppercase">
                        <tr>
                            <th>
                                <label><b>Assessment</b></label>
                            </th>
                            <th>
                                <label><b>Existing Exam Date</b></label>
                            </th>
                            <th>
                                <label><b>Select Session</b></label>
                            </th>
                            <th>
                                <label><b>Scheduled Subject List</b></label>
                            </th>
                            <th>
                                <label><b>New Date</b></label>
                            </th>
                            <th>
                                <label><b>Select Session</b></label>
                            </th>
                            <th>
                                <label><b>Action</b></label>
                            </th>
                        </tr>
                        <tr>
                            <td>
                                <?php
									include "../php/Assessment.php";
								?>
							</td>
							<td>
                                <input class="form-control" type="Date" name="exist_date" id="exist_date" />
                            </td>
                            <td>
                                <select name="exist_sess" id="exist_sess" class="form-control" width="100%">Choose Session
                                    <option  selected disabled hidden>Select Session</option>
                                    <option value="FN">FN</option>
                                    <option value="AN">AN</option>
                                </select>
                            </td>
                            <td>
                                <div id="sublist" name="sublist"></div>
                            </td>
                            <td>
                                <input class="form-control" type="Date" name="new_date" id="new_date" />
                            </td>
                            <td>
                                <select name="new_sess" id="new_sess" class="form-control">Choose Session
                                    <option selected disabled hidden>Select Session</option>
                                    <option value="FN">FN</option>
                                    <option value="AN">AN</option>
                                </select>
                            </td>
                            <td>
                                <button type="submit" class="btn btn-primary" id="changeTT" name="changeTT" disabled>Change</button>
                            </td>
                        </tr>

                    </tbody>
                </table>
                <div id="status" name="status"></div>
        </form>
        </div>
    </div>
    <script>
        $('#new_sess').change(function(){ 
        			var ass = document.querySelector(".changeTable #ass").value;
        	        var exist_date = $('#exist_date').val(); 
                    var new_date = $('#new_date').val(); 
        			var exist_sess= $('#exist_sess').val(); 
                    var new_sess = $('#new_sess').val(); 
        			var sub = $('#sub').val();
                   $.ajax({  
                        url:"change_date.php",  
                        method:"GET",  
                        data:{ass:ass,exist_date:exist_date,new_date:new_date,exist_sess:exist_sess,new_sess:new_sess,sub:sub},  
                        success:function(response){ 
        							//console.log(response);			
                             $('#status').html(response);  
        					 
                        }  
        				
                   });  
              });
        	  
        	  	$('#exist_sess').change(function(){ 
        	        var exist_date = $('#exist_date').val(); 
                    var ass = document.querySelector(".changeTable #ass").value;
        			var exist_sess= $('#exist_sess').val(); 
                    
                   $.ajax({  
                        url:"change_sub.php",  
                        method:"GET",  
                        data:{ass:ass,exist_date:exist_date,exist_sess:exist_sess},  
                        success:function(response){ 
        					// console.log(response);			
                             $('.changeTable #sublist').html(response);  
        					 
                        }  
        				
                   });  
              });
    </script>