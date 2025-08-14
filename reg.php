<?php
$conn=pg_connect("host=192.168.16.1 port=5432 dbname=tyb17 user=tyb17");
if(!$conn)
	echo " connection error";

else
	echo " connection done";


$name= $_POST['name'];

$mail= $_POST['email'];

$pass= $_POST['new-password'];

//echo"$pass";


$q2="insert into register values('$name','$mail',$pass);";

$result= pg_query($conn,$q2);


	if(!$result)
	{
		

		header("location:reg.html");
		//echo"error";
	}
	else
	{
		header("location:successfullyreg.html");
	
		//echo"successful";
	}
pg_close($conn);


?>
