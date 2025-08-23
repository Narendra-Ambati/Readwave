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
 $fname=$_POST["name"];
 $name=$_SESSION["user"];
 $email=$_POST["mail"];
 $rno=$_POST["rno"];
 $feedback=$_POST["feedback"];
 $check="SELECT username FROM feedback WHERE username= '$name' ";
 $query=$conn->query($check);
 $rows=$query->num_rows;
 if($rows == 0)
 {
    $sql="INSERT INTO feedback(fullname,username,email,pinno,feedback)
        VALUES('$fname','$name','$email','$rno','$feedback')";
    if($conn->query($sql))
	 {
		echo"<script>alert('Feedback Posted Successfully...');window.location='pfeedback.php';</script>";
	 }
	 else
     {
		echo" <script>alert('Sorry, could not post feedback...');window.location='pfeedback.php';</script>";
	 }
 }
 else
 {
	 echo" <script>alert('Sorry, your Feedback is already Posted...');window.location='pfeedback.php';</script>";
 }
 $conn->close();
?>