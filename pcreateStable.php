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
$sql='create table student(fullname varchar(100),username varchar(80),pinno varchar(50),gender varchar(15),age varchar(30),mail varchar(80),mobile varchar(30),college varchar(80),father varchar(50),mother varchar(50),village varchar(50),password varchar(30))';
  if($conn->query($sql))
  {
	echo"table created successfully";
  }
  else
  {
	echo"could not connect".$conn->error($conn);
  }
?>