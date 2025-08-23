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
 $username=$_POST["user"];
 $password=$_POST["upwd"];
 $sql="SELECT * FROM student WHERE username= '$username' ";
 $query=$conn->query($sql);
 $rows=$query->num_rows;
 $data=$query->fetch_assoc();
  if($rows == 0)
   {
	 echo"<script>alert('User does not Exist');window.location='index.php';</script>";
   }
  else if($data['password']!=$password)
   {
	 echo"<script>alert('Invalid Password');window.location='index.php';</script>";
   }
  else if($data['password']==$password)
   {
	 session_start();
	 $_SESSION["username"]=$data["fullname"];
	 $_SESSION["user"]=$data["username"];
	 echo"<script>window.location='pshome.php';</script>";
   }
   $conn->close();
?>