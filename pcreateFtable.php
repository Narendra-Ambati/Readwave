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
 $sql='create table files(id int AUTO_INCREMENT primary key,regulation varchar(100),branch varchar(50),semester varchar(50),cc varchar(50),cn varchar(50),filename varchar(200) NOT NULL,filesize int NOT NULL,filetype varchar(200) NOT NULL,fullname varchar(150),uploaddate timestamp default current_timestamp,type varchar(50))';
  if($conn->query($sql))
  {
	echo"table created successfully";
  }
  else
  {
	echo"could not connect".$conn->error($conn);
  }
?>