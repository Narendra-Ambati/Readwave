<?php
 session_start();
 $adminname = $_SESSION["admin"];
 if($_SERVER["REQUEST_METHOD"] == "POST")
 {
	 if(isset($_FILES["file"]) && $_FILES["file"]["error"] == 0)
	 {
		 $target_dir = "uploadedfiles/";
		 $target_file = $target_dir . basename($_FILES["file"]["name"]);
		 $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
		 $allowed_types = array("pdf");
		 if(!in_array($file_type, $allowed_types))
		 {
			 echo "<script>alert('Sorry, only PDF is allowed');window.location='puploadfile.php';</script>";
		 }
		 else
		 {
			 if(move_uploaded_file($_FILES["file"]["tmp_name"], $target_file))
			 {
				 $filename = $_FILES["file"]["name"];
				 $filesize = $_FILES["file"]["size"];
				 $filetype = $_FILES["file"]["type"];
				 $host="localhost";
				 $user="root";
				 $pass="";
				 $dbname="ebooksharing";
				 $conn=new mysqli($host,$user,$pass,$dbname);
				 if($conn->connect_error)
				 {
					die("could not connect:".$conn->connect_error);
				 }
				 $regulation=$_POST["regulation"];
				 $branch=$_POST["branch"];
				 $semester=$_POST["sem"];
				 $type=$_POST["type"];
				 $cc=$_POST["cc"];
				 $cn=$_POST["cn"];
				 $check="SELECT filename from files where filename= '$filename' and branch= '$branch' ";
				 $result=$conn->query($check);
				 if($result->num_rows == 0)
				 {
				 $sql="INSERT INTO files(regulation,branch,semester,cc,cn,filename,filesize,filetype,admin,type)
				   values('$regulation','$branch','$semester','$cc','$cn','$filename','$filesize','$filetype','$admin','$type')";
				   if($conn->query($sql))
				   {
						echo "<script>alert('File Uploaded Successfully');window.location='puploadfile.php';</script>";
				   }
				   else
				   {
						echo "<script>alert('File doesn't Uploaded');window.location='puploadfile.php';</script>";
				   }
				 }
				 else
				 {
					 echo "<script>alert('File name already exist...!\\nplease change the file name and upload');window.location='puploadfile.php';</script>";
				 }
			 }
			 else
			 {
				 echo "<script>alert('File doesn't Uploaded');window.location='puploadfile.php';</script>";
			 }
		 }
	 }
	 else
	 {
	     echo "<script>alert('File doesn't Uploaded');window.location='puploadfile.php';</script>";
     }
 }
 else
 {
    echo "<script>alert('File doesn't Uploaded');window.location='puploadfile.php';</script>";
 }
 $conn->close();
?>