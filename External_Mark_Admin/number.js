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
	else
	{
		alert("Marks should be a valid number");
       field.value="";
       field.focus();
       return false;
	}
} 