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
 $sql='CREATE TABLE feedback(fullname varchar(100),username varchar(80),email varchar(180),pinno varchar(50),feedback varchar(300))';
 if($conn->query($sql))
  {
	echo"table created successfully";
  }
  else
  {
	echo"could not connect".$conn->error($conn);
  }
  $conn->close();
?>