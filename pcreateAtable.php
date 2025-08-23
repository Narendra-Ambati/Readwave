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
$sql='create table admin(fullname varchar(150),mail varchar(80),mobile varchar(30),designation varchar(50),username varchar(80),password varchar(30))';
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