<?php
 session_start();
 if(!isset($_SESSION["admin"]))
 {
	 header("Location: index.php");
	 exit();
 }
?>
<?php
 function deleterow()
 {
	 $host="localhost";
     $user="root";
     $pass="";
     $dbname="ebooksharing";
     $conn=new mysqli($host,$user,$pass,$dbname);
     if($conn->connect_error)
     {
     die("could not connect:".$conn->connect_error);
     }
	 if(isset($_POST['delete']))
     {
	 $delete="DELETE FROM admin WHERE username= '$_POST[delete]' ";
     }
     if(isset( $_POST['username']))
     {
	 $delete="DELETE FROM admin WHERE username= '$_POST[username]' ";
     }
	 if($conn->query($delete))
	 {
		 header("Location: premoveadmin.php");
	 }
	 else
	 {
		 header("Location: premoveadmin.php");
	 }
 }
 if(isset($_POST['delete']))
 {
	 deleterow();
 }
 if(isset( $_POST['username']))
 {
	 deleterow();
 }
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
  <title>Remove Faculty</title>
  <link href="padmins.css" type="text/css" rel="stylesheet">
  <style>
    .delete:hover
	{
		background-color: blue;
		color: white;
		cursor: pointer;
	}
  </style>
 </head>
 <body>
  <br><br><br><br><br><br><br>
  <div style="width: 100%; position: fixed;left: 75px; background-color: white; padding-top: 20px; padding-bottom: 15px;" ><form onsubmit='return confirming()'  method='post'>
    <b><label for="username">Username:-</label></b>&nbsp&nbsp&nbsp&nbsp&nbsp
    <input type="text" name='username' required placeholder="Enter Username" />
	<button type='submit' class='delete' style= 'border-radius: 10px; border: solid 1px' >Delete</button>
  </form></div><br><br><br><br>
  <body>
  <?php
  if($_SESSION["designation"] == "PRINCIPAL")
  {
  ?>
  <center><table border="1" style="border-collapse: collapse; text-align: left; width: 100%; position: fixed; top: 96px; left: 0px">
   <thead>
    <tr style="background-color: coral;" >
	 <th colspan="5" rowspan="2" align="center" style="font-size: 30px;">Faculty</th>
	</tr>
	<tr style="background-color: coral;"></tr>
   </thead></table></center>
  <h2>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<u>Diploma in Computer Engineering</u></h2><br>
  <div class="table">
  <center><table border="1" style="border-collapse: collapse; text-align: left;">
   <thead>
    <tr style='background-color: #ffb499;'>
	 <th width="5">S.No.</th>
	 <th width="280">Fullname</th>
	 <th width="130">Username</th>
	 <th width="270">Email</th>
	 <th width="130">Mobile No.</th>
	 <th width="130">Designation</th>
	 <th width="50">Delete</th>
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
			 <td><form onsubmit='return confirming()'  method='post'>
		       <button type='submit' name='delete' class='delete' value=<?php echo $data['username']; ?> style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			  </form>
		     </td>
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
	 <th width="5">S.No.</th>
	 <th width="280">Fullname</th>
	 <th width="130">Username</th>
	 <th width="270">Email</th>
	 <th width="130">Mobile No.</th>
	 <th width="130">Designation</th>
	 <th width="50">Delete</th>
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
			 <td><form onsubmit='return confirming()'  method='post'>
		       <button type='submit' name='delete' class='delete' value=<?php echo $data['username']; ?> style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			  </form>
		     </td>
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
	 <th width="5">S.No.</th>
	 <th width="280">Fullname</th>
	 <th width="130">Username</th>
	 <th width="270">Email</th>
	 <th width="130">Mobile No.</th>
	 <th width="130">Designation</th>
	 <th width="50">Delete</th>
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
			 <td><form onsubmit='return confirming()'  method='post'>
		       <button type='submit' name='delete' class='delete' value=<?php echo $data['username']; ?> style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			  </form>
		     </td>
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
	 <th width="5">S.No.</th>
	 <th width="280">Fullname</th>
	 <th width="130">Username</th>
	 <th width="270">Email</th>
	 <th width="130">Mobile No.</th>
	 <th width="130">Designation</th>
	 <th width="50">Delete</th>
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
			 <td><form onsubmit='return confirming()'  method='post'>
		       <button type='submit' name='delete' class='delete' value=<?php echo $data['username']; ?> style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			  </form>
		     </td>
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
	 <th width="5">S.No.</th>
	 <th width="280">Fullname</th>
	 <th width="130">Username</th>
	 <th width="270">Email</th>
	 <th width="130">Mobile No.</th>
	 <th width="130">Designation</th>
	 <th width="50">Delete</th>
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
			 <td><form onsubmit='return confirming()'  method='post'>
		       <button type='submit' name='delete' class='delete' value=<?php echo $data['username']; ?> style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			  </form>
		     </td>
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
  ?><br><div><center><table border="1" style="border-collapse: collapse; text-align: left;">
   <thead>
    <tr style="background-color: coral; height: 50px;" >
	 <th colspan="7" align="center" style="font-size: 30px;">Faculty</th>
	</tr>
	<tr style="background-color: coral;">
	</tr>
    <tr style='background-color: #ffb499;'>
	 <th width="5">S.No.</th>
	 <th width="280">Fullname</th>
	 <th width="130">Username</th>
	 <th width="270">Email</th>
	 <th width="130">Mobile No.</th>
	 <th width="130">Designation</th>
	 <th width="50">Delete</th>
	</tr>
   </thead>
   <tbody>
    <?php
	  $branch=$_SESSION["branch"];
	  $sql="select * from admin where branch= '$branch' ORDER BY designation DESC ";
      $query=$conn->query($sql);
      $rows=$query->num_rows;
	 if($rows > 1)
	 {
		$i=1;
		while($data = $query->fetch_assoc())
		{
			if($data["fullname"] != $_SESSION["admin"])
			{
			?>
			<tr>
			 <td><?php echo $i,"."; ?></td>
			 <td><?php echo $data['fullname']; ?></td> 
			 <td><?php echo $data['username']; ?></td> 
			 <td><?php echo $data['mail']; ?></td> 
			 <td><?php echo $data['mobile']; ?></td> 
			 <td><?php echo $data['designation']; ?> </td>
			 <td><form onsubmit='return confirming()'  method='post'>
		       <button type='submit' name='delete' class='delete' value=<?php echo $data['username']; ?> style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			  </form>
		     </td>
			</tr>
			<?php
			}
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
  </div><br><br><br><br>
  <script>
   window.onload = function()
   {
	   var button = document.getElementById("addadmin");
	   button.classList.add("active");
   };
   function logout()
   {
	   window.location.href = "plogout.php";
   }
   function confirming()
   {
	   if(confirm('Do you want to Delete..?'))
	   {
		   return true;
	   }
	   else
	   {
		   return false;
	   }
   }
  </script>
  </body>
 </html>
<?php
 $conn->close();
?>