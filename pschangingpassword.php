<?php
 session_start();
 $host="localhost";
 $user="root";
 $pass="";
 $dbname="ebooksharing";
 $conn=new mysqli($host,$user,$pass,$dbname);
 if($conn->connect_error)
  {
    die("could not connect:".$conn->connect_error);
  }
  $user=$_POST["username"];
  $op=$_POST["op"];
  $np=$_POST["np"];
  $cp=$_POST["cp"];
  $sql="SELECT password,fullname FROM student WHERE username= '$user' ";
  $query=$conn->query($sql);
  $rows=$query->num_rows;
  $data=$query->fetch_assoc();
  if($rows > 0 and $_SESSION["username"] == $data['fullname'])
  {
	  if($op == $data['password'])
	  {
	  $change="UPDATE student SET password= '$np' WHERE username= '$user' ";
	  if($conn->query($change))
	  {
		  echo"<script>alert('Password changed Successfully\\nNew Password:- $np');window.location='pshome.php';</script>";
	  }
	  else
	  {
		  echo"<script>alert('Sorry, An ERROR occur when changing the password');window.location='pschangepassword.php';</script>";
	  }
	  }
	  else
	  {
		  echo"<script>alert('Sorry, Old Password is mismatch');window.location='pschangepassword.php';</script>";
	  }
  }
  else
  {
	  echo"<script>alert('Sorry, An ERROR occur when changing the password [OR]\\nInvalid Username');window.location='pschangepassword.php';</script>";
  }
 $conn->close();
?>