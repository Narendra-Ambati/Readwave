<?php
 session_start();
 if(!isset($_SESSION["admin"]))
 {
	 header("Location: index.php");
	 exit();
 }
?>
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
?>
<!DOCTYPE html>
<html>
 <head>
  <title>Faculty</title>
  <link href="padmins.css" type="text/css" rel="stylesheet">
 </head>
 <body>
  <?php
  if($_SESSION["designation"] == "PRINCIPAL")
  {
  ?><br><br><br><br><br>
  <center><table border="1" style="border-collapse: collapse; text-align: left; width: 100%; position: fixed; top: 96px; left: 0px">
   <thead>
    <tr style="background-color: coral;" >
	 <th colspan="5" rowspan="2" align="center" style="font-size: 30px;">Faculty</th>
	 <th width="100" align="center" ><form action="paddadmin.php" ><button type="submit" class="adddel" id="adddel" >add</button></form></th>
	</tr>
	<tr style="background-color: coral;">
	 <th align="center" ><form action="premoveadmin.php" ><button type="sumbit" class="adddel" id="adddel" >delete</button></form></th>
	</tr>
   </thead></table></center><br><br><br><br>
  <h2>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<u>Diploma in Computer Engineering</u></h2><br>
  <div class="table">
  <center><table border="1" style="border-collapse: collapse; text-align: left;">
   <thead>
    <tr style='background-color: #ffb499;'>
	 <th width="5" >S.No.</th>
	 <th width="300" >Fullname</th>
	 <th width="150" >Username</th>
	 <th width="280" >Email</th>
	 <th width="140" >Mobile No.</th>
	 <th width="140">Designation</th>
	</tr>
   </thead>
   <tbody>
    <?php
	  $sql="select * from admin where branch='DCME' ORDER BY designation DESC ";
      $query=$conn->query($sql);
      $rows=$query->num_rows;
	 if($rows > 0)
	 {
		$i=1;
		while($data = $query->fetch_assoc())
		{
			?>
			<tr>
			 <td><?php echo $i,"."; ?></td>
			 <td><?php echo $data['fullname']; ?></td> 
			 <td><?php echo $data['username']; ?></td> 
			 <td><?php echo $data['mail']; ?></td> 
			 <td><?php echo $data['mobile']; ?></td> 
			 <td><?php echo $data['designation']; ?> </td>
			</tr>
			<?php
			$i=$i+1;
	    }
	 }
	else
	{
		?>
		<tr>
		 <td colspan="9"><center>No faculty details are available</center></td> 
		</tr>
	    <?php
	}
	?>
	</tbody>
   </table></center>
  </div><br><br><br>
  <h2>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<u>Diploma in Electronics and Communication Engineering</u></h2><br>
  <div class="table">
  <center><table border="1" style="border-collapse: collapse; text-align: left;">
   <thead>
    <tr style='background-color: #ffb499;'>
	 <th width="5" >S.No.</th>
	 <th width="300" >Fullname</th>
	 <th width="150" >Username</th>
	 <th width="280" >Email</th>
	 <th width="140" >Mobile No.</th>
	 <th width="140">Designation</th>
	</tr>
   </thead>
   <tbody>
    <?php
	  $sql="select * from admin where branch='DECE' ORDER BY designation DESC ";
      $query=$conn->query($sql);
      $rows=$query->num_rows;
	 if($rows > 0)
	 {
		$i=1;
		while($data = $query->fetch_assoc())
		{
			?>
			<tr>
			 <td><?php echo $i,"."; ?></td>
			 <td><?php echo $data['fullname']; ?></td> 
			 <td><?php echo $data['username']; ?></td> 
			 <td><?php echo $data['mail']; ?></td> 
			 <td><?php echo $data['mobile']; ?></td> 
			 <td><?php echo $data['designation']; ?> </td>
			</tr>
			<?php
			$i=$i+1;
	    }
	 }
	else
	{
		?>
		<tr>
		 <td colspan="9"><center>No faculty details are available</center></td> 
		</tr>
	    <?php
	}
	?>
	</tbody>
   </table></center>
  </div><br><br><br>
  <h2>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<u>Diploma in Electrical and Electronics Engineering</u></h2><br>
  <div class="table">
  <center><table border="1" style="border-collapse: collapse; text-align: left;">
   <thead>
    <tr style='background-color: #ffb499;'>
	 <th width="5" >S.No.</th>
	 <th width="300" >Fullname</th>
	 <th width="150" >Username</th>
	 <th width="280" >Email</th>
	 <th width="140" >Mobile No.</th>
	 <th width="140">Designation</th>
	</tr>
   </thead>
   <tbody>
    <?php
	  $sql="select * from admin where branch='DEEE' ORDER BY designation DESC ";
      $query=$conn->query($sql);
      $rows=$query->num_rows;
	 if($rows > 0)
	 {
		$i=1;
		while($data = $query->fetch_assoc())
		{
			?>
			<tr>
			 <td><?php echo $i,"."; ?></td>
			 <td><?php echo $data['fullname']; ?></td> 
			 <td><?php echo $data['username']; ?></td> 
			 <td><?php echo $data['mail']; ?></td> 
			 <td><?php echo $data['mobile']; ?></td> 
			 <td><?php echo $data['designation']; ?> </td>
			</tr>
			<?php
			$i=$i+1;
	    }
	 }
	else
	{
		?>
		<tr>
		 <td colspan="9"><center>No faculty details are available</center></td> 
		</tr>
	    <?php
	}
	?>
	</tbody>
   </table></center>
  </div><br><br><br>
  <h2>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<u>Diploma in Mechanical Engineering</u></h2><br>
  <div class="table">
  <center><table border="1" style="border-collapse: collapse; text-align: left;">
   <thead>
    <tr style='background-color: #ffb499;'>
	 <th width="5" >S.No.</th>
	 <th width="300" >Fullname</th>
	 <th width="150" >Username</th>
	 <th width="280" >Email</th>
	 <th width="140" >Mobile No.</th>
	 <th width="140">Designation</th>
	</tr>
   </thead>
   <tbody>
    <?php
	  $sql="select * from admin where branch='DME' ORDER BY designation DESC ";
      $query=$conn->query($sql);
      $rows=$query->num_rows;
	 if($rows > 0)
	 {
		$i=1;
		while($data = $query->fetch_assoc())
		{
			?>
			<tr>
			 <td><?php echo $i,"."; ?></td>
			 <td><?php echo $data['fullname']; ?></td> 
			 <td><?php echo $data['username']; ?></td> 
			 <td><?php echo $data['mail']; ?></td> 
			 <td><?php echo $data['mobile']; ?></td> 
			 <td><?php echo $data['designation']; ?> </td>
			</tr>
			<?php
			$i=$i+1;
	    }
	 }
	else
	{
		?>
		<tr>
		 <td colspan="9"><center>No faculty details are available</center></td> 
		</tr>
	    <?php
	}
	?>
	</tbody>
   </table></center>
  </div><br><br><br>
  <h2>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<u>Diploma in Civil Engineering</u></h2><br>
  <div class="table">
  <center><table border="1" style="border-collapse: collapse; text-align: left;">
   <thead>
    <tr style='background-color: #ffb499;'>
	 <th width="5" >S.No.</th>
	 <th width="300" >Fullname</th>
	 <th width="150" >Username</th>
	 <th width="280" >Email</th>
	 <th width="140" >Mobile No.</th>
	 <th width="140">Designation</th>
	</tr>
   </thead>
   <tbody>
    <?php
	  $sql="select * from admin where branch='DCE' ORDER BY designation DESC ";
      $query=$conn->query($sql);
      $rows=$query->num_rows;
	 if($rows > 0)
	 {
		$i=1;
		while($data = $query->fetch_assoc())
		{
			?>
			<tr>
			 <td><?php echo $i,"."; ?></td>
			 <td><?php echo $data['fullname']; ?></td> 
			 <td><?php echo $data['username']; ?></td> 
			 <td><?php echo $data['mail']; ?></td> 
			 <td><?php echo $data['mobile']; ?></td> 
			 <td><?php echo $data['designation']; ?> </td>
			</tr>
			<?php
			$i=$i+1;
	    }
	 }
	else
	{
		?>
		<tr>
		 <td colspan="9"><center>No faculty details are available</center></td> 
		</tr>
	    <?php
	}
	?>
	</tbody>
   </table></center>
  </div>
  <?php
  }
  else
  {
  ?><br><br><br><br><br><br><br><div><center><table border="1" style="border-collapse: collapse; text-align: left;">
   <thead>
    <tr style="background-color: coral;" >
	 <th colspan="5" rowspan="2" align="center" style="font-size: 30px;">Faculty</th>
	 <th width="100" align="center" ><form action="paddadmin.php" ><button type="submit" class="adddel" id="adddel" >add</button></form></th>
	</tr>
	<tr style="background-color: coral;">
	 <th align="center" ><form action="premoveadmin.php" ><button type="sumbit" class="adddel" id="adddel" >delete</button></form></th>
	</tr>
    <tr style='background-color: #ffb499;'>
	 <th width="5" >S.No.</th>
	 <th width="300" >Fullname</th>
	 <th width="150" >Username</th>
	 <th width="280" >Email</th>
	 <th width="140" >Mobile No.</th>
	 <th width="140">Designation</th>
	</tr>
   </thead>
   <tbody>
    <?php
	  $branch=$_SESSION["branch"];
	  $sql="select * from admin where branch= '$branch' ORDER BY designation DESC ";
      $query=$conn->query($sql);
      $rows=$query->num_rows;
	 if($rows > 0)
	 {
		$i=1;
		while($data = $query->fetch_assoc())
		{
			?>
			<tr>
			 <td><?php echo $i,"."; ?></td>
			 <td><?php echo $data['fullname']; ?></td> 
			 <td><?php echo $data['username']; ?></td> 
			 <td><?php echo $data['mail']; ?></td> 
			 <td><?php echo $data['mobile']; ?></td> 
			 <td><?php echo $data['designation']; ?> </td>
			</tr>
			<?php
			$i=$i+1;
	    }
	 }
	else
	{
		?>
		<tr>
		 <td colspan="9"><center>No faculty details are available</center></td> 
		</tr>
	    <?php
	}
  }
  ?>
	</tbody>
   </table></center></div>
  <div class="header" id="myHeader" >
   <div class="sname" ><span >&nbspHi...<?php echo $_SESSION["admin"];?> !!</span></div>
   <a href="pachangepassword.php" ><button class="cp">Change Password</button></a>
   <div></div>
   <button class="lo" onclick="logout()" >Log Out</button>
  </div>
  <div class="topbg" id="topbg" ></div>
  <div class="readwave">
   <img src="Readwave.png" width="260" height="80"/>
  </div>
  <div class="buttons">
   <a href="pahome.php"><button class="butt">Home</button></a>
   <a href="pabranch.php"><button class="butt">Branch</button></a>
   <a href="puploadfile.php"><button class="butt" >Upload</button></a>
   <a href="padmins.php"><button class="butt" id="addadmin" >Faculty</button></a>
   <a href="psfeedback.php"><button class="butt">Student Feedbacks</button></a>
   <a href="paaboutus.php" ><button class="butt" id="aboutus" >About us</button></a>
  </div>
  <script>
   window.onload = function()
   {
	   var button = document.getElementById("addadmin");
	   button.classList.add("active");
	   var check = "<?php echo $_SESSION["designation"];  ?>" ;
	   let btns = document.querySelectorAll(".adddel");
       if(check == "HOD" || check == "PRINCIPAL")
	   {
		   btns.forEach( adddel =>{
           adddel.disabled = false;
		   adddel.classList.add('enable'); });
	   }
	   else
	   {
		   btns.forEach( adddel =>{
           adddel.disabled = true;
		   adddel.classList.remove('enable'); });
	   }
   };
   function logout()
   {
	   window.location.href = "plogout.php";
   }
  </script>
  <br><br><br><br>
  </body>
 </html>
<?php
 $conn->close();
?>