<?php
 $host="localhost";
 $user="root";
 $pass="";
 $dbname="ebooksharing";
 $conn=new mysqli($host,$user,$pass,$dbname);
 if($conn->connect_error)
  {
    die("could not connect:".$conn->connect_error);
  } 
 $designation="PRINCIPAL";
 $uname="principal";
 $pass="123";
 $branch="ADMIN";
 $sql="insert into admin(designation,username,password,branch)
       values('$designation','$uname','$pass','$branch')";
 if($conn->query($sql))
	 {
		echo"<script>alert('login created successfully...\\nusername: $uname \\npassword: $pass');window.location='psloginpage.php';</script>";
	 }
	 else
     {
		echo" <script>alert('login doesn't created');window.location='psloginpage.php';</script>";
	 }
 $conn->close();
?>