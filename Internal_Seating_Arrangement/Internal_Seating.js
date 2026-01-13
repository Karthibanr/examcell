function studCount(field){
    let sum=parseInt(document.getElementById('stc').value);
    if(field.checked ==true)
    { 
	var checkField=field.id.split("_");
        var chkField=checkField[0]+"_"+checkField[2];
        var chgField;
        if(checkField[0]=="bid"){
	    sum+=Number(field.value);
	    //alert(sum);
            chgField="bat_"+checkField[2]+"_"+checkField[2];
		//alert(chgField);
            if(document.getElementById(chgField).checked == true)
            {
                $("#"+chgField).not(this).prop('checked', false); 
                sum-=Number(document.getElementById(chgField).value);
            }
	//	alert(sum);
        }
        else if(checkField[0]=="bat"){
            sum+=Number(field.value);
            chgField=document.getElementsByClassName("bid_"+checkField[1]);
            var l=chgField.length;
            for(var i = 0; i < l; ++i) {
                if((chgField[i]).checked == true)
                {
                    $("#"+chgField[i].id).not(this).prop('checked', false); 
                    sum-=Number(document.getElementById(chgField[i].id).value);
                }
            }
        }
        else
        {
            sum+=Number(field.value);
        }
    }
    else
    {
        sum-=Number(field.value);
    }
//	alert("Hello");
    document.getElementById('stc').value=sum;
 }
 function studHallCount(field){
	 var sum=parseInt(document.getElementById('selectCap').value);
	 if(field.checked ==true)
		sum+=(Number(field.value)*2);
	 else
		sum-=(Number(field.value)*2);
	 document.getElementById('selectCap').value=sum;
 }
 
