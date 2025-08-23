<?php
 session_start();
 if(!isset($_SESSION["username"]))
 {
	 header("Location: index.php");
	 exit();
 }
?>
<!DOCTYPE html>
<html>
 <head>
  <title>Student Profile</title>
  <script>
   function logout()
   {
	   window.location='pshome.php'; 
   }
  </script>
  <style>
   #bt:hover
   {
	  background-color: #0066cc;
      color: white;
	  cursor: pointer;
   }
  </style>   
 </head>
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
 $user=$_SESSION["username"];
 $sql="SELECT * FROM student WHERE fullname= '$user' ";
 $pass=$conn->query($sql);
 $rows=$pass->num_rows;
 $zero=0;
 $data=$pass->fetch_assoc();
  if($rows == 0)
   {?>
     <body style="background-color: #0099cc"; >
      <div style="height: 50px; background-color: white;" >
	    <h1>No Data Found</h1>
      </div>	 
	 </body>
	 </html><?php
   }
  else
   {?>
	 <body style="background-color: #d9d9d9; " >
      <div style="height: 700px; background-color: white; font-family: 'Lucida sans';" >
      <center><div align=center style= "background-color:#f2f2f2;border-radius:50px;width:900px;" ><div style= "background-color:#0066cc;color:#330033;border-top-left-radius:50px;border-top-right-radius:50px; height: 85px" ><h1 align="center"><br>Student Profile...</h1><hr></div>
	  <br><table border="1" width="800px" height="510px" style= "background-color:#e6f2ff;border-radius:10px" >
	        <tr align="left">
			 <th colspan="2" style= "color:#003366; height: 80px;" ><h2>&nbspHi... <?php echo $data["fullname"]; ?></h2></th>
			</tr>
			<tr>
			 <th colspan="2" style= "background-color:#0099cc" >Student details</th>
            </tr>
            <tr>
             <td><b>&nbspUsername</b></td>
			 <td>&nbsp&nbsp<?php echo $data["username"]; ?></td>
            </tr>
			<tr>
             <td><b>&nbspPin No.</b></td>
			 <td>&nbsp&nbsp<?php echo $data["pinno"]; ?></td>
            </tr>
			<tr>
             <td><b>&nbspGender</b></td>
			 <td>&nbsp&nbsp<?php echo $data["gender"]; ?></td>
            </tr>
			<tr>
             <td><b>&nbspD.O.B</b>&nbsp&nbsp(yy-dd-mm)</td>
			 <td>&nbsp&nbsp<?php echo $data["age"]; ?></td>
            </tr>
			<tr>
             <td><b>&nbspMail ID</b></td>
			 <td>&nbsp&nbsp<?php echo $data["mail"]; ?></td>
            </tr>
			<tr>
             <td><b>&nbspMobile NO.</b></td>
			 <td>&nbsp&nbsp<?php echo $data["mobile"]; ?></td>
            </tr>
			<tr>
			 <th colspan="2" style= "background-color:#0099cc" >Personal details</th>
			</tr>
			<tr>
			 <td><b>&nbspFather Name</b></td>
			 <td>&nbsp&nbsp<?php echo $data["father"]; ?></td>
			</tr>
			<tr>
			 <td><b>&nbspMother Name</b></td>
			 <td>&nbsp&nbsp<?php echo $data["mother"]; ?></td>
			</tr>
			<tr>
			 <td><b>&nbspCollege Name</b></td>
			 <td>&nbsp&nbsp<?php echo $data["college"]; ?></td>
			</tr>
			<tr>
			 <td><b>&nbspVillage Name</b></td>
			 <td>&nbsp&nbsp<?php echo $data["village"]; ?></td>
			</tr>
          </table><br><input type="button" id="bt" onclick="logout()" value="Home" style= "height:30px; width:120px; border-color: #0099cc; font-size:20px; font-family:bold; border-radius: 20px;" /><br><br></div></center></div>	
     </body>
    </html>	<?php 
   }
 ?>