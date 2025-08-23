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
 $fname=$_POST["fullname"];
 $uname=$_POST["username"];
 $designation=$_POST["designation"];
 $branch=$_POST["branch"];
 $mail=$_POST["mail"];
 $phn=$_POST["phn"];
 $pass="srivasavi";
 $sql="SELECT * FROM admin WHERE username= '$uname' ";
 $query=$conn->query($sql);
 $rows=$query->num_rows;
 if($rows>=1)
  {
	 echo"<script>alert('username already exist...'); window.location='paddadmin.php'</script>";
  }
 else
  {
     $sql="insert into admin(fullname,mail,mobile,designation,username,password,branch)
       values('$fname','$mail','$phn','$designation','$uname','$pass','$branch')";
     if($conn->query($sql))
	 {
		echo"<script>alert('login created successfully...\\nusername: $uname \\npassword: $pass');window.location='paddadmin.php';</script>";
	 }
	 else
     {
		echo" <script>alert('login doesn't created');window.location='paddingadmins.php';</script>";
	 }
  }
 $conn->close();
?>