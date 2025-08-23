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
	 $path = "uploadedfiles/" . $_POST['delete'];
	 if(unlink($path))
	 {
	 $delete="DELETE FROM files WHERE filename= '$_POST[delete]' ";
	 if($conn->query($delete))
	 {
		 header("Location: pafiles.php");
	 }
	 else
	 {
		 header("Location: pafiles.php");
	 }
	 }
 }
 if(isset($_POST['delete']))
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
 session_start();
 $branch=$_SESSION["branch"];
 $semester=$_SESSION["semester"];
 $reg1="C-20";
 $type1="notes";
 $sql1 = "SELECT * FROM files WHERE regulation= '$reg1' and type= '$type1' and branch= '$branch' and semester= '$semester' ORDER BY cc ";
 $result=$conn->query($sql1);
 echo"
	 <!DOCTYPE html>
	 <html>
	 <script>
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
	 <style>
	  table
	  {
		  width: 75%;
		  text-align: center;
	  }
	  tr:nth-child(even)
	  {
		  background-color: white;
	  }
	  tr:nth-child(odd)
	  {
		  background-color: #e6e6fa;
	  }
	  tr:hover
	  {
		  background-color:  #d4d4f7;
	  }
	  .delete:hover
	 {
	  background-color: blue;
	  color: white;
	  cursor: pointer;
	  border-radius: 10px;
	 }
	 </style>
	 </html>
	 <body style=background-color: #f2f2f2>";
 if($result->num_rows > 0)
 {
	 echo"
	 <h2>C-20 Regulation:-</h2><br>
      <center><table border=1 style= 'background-color:white; border-collapse: collapse;'>
	   <tr style='background-color: coral;'>
	    <th>S.No.</th>
		<th>Course Code</th>
		<th>Course Name</th>
		<th>File Name</th>
		<th>Preview</th>
		<th>Download</th>
		<th>Delete</th>
	   </tr>";
	 $i=1;
	 while($row1 = $result->fetch_assoc())
	 {
		 $filepath = "uploadedfiles/" . $row1['filename'];
		 echo"<tr>
		       <td><b>$i.<b></td>
			   <td>$row1[cc]</td>
			   <td>$row1[cn]</td>
			   <td>$row1[filename]</td>
			   <td><a href='$filepath' target='_blank' preview>View</a></td>
			   <td><a href='$filepath' download>Download</a></td>
			   <td><form onsubmit='return confirming()'  method='post' >
		        <button type='submit' name='delete' class='delete' value='$row1[filename]' style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			    </form>
		       </td>
			  </tr>";
		 $i=$i+1;
	 }
	 echo"</table></center>";
 }
 else
 {
 echo" 
   <h2>C-20 Regulation:-</h2>
   <p style='color:#cccccc; font-size:40px; text-align:center;' >Files are not available</p>"; 
 }
 $reg2="C-20";
 $type2="questionpaper";
 $sql2 = "SELECT * FROM files WHERE regulation= '$reg2' and type= '$type2' and branch= '$branch' and semester= '$semester' ORDER BY cc ";
 $result2=$conn->query($sql2);
 if($result2->num_rows > 0)
 {
	 echo"
	 <h2>Question papers:-</h2><br>
      <center><table border=1 style= 'background-color:white; border-collapse: collapse;'>
	   <tr style='background-color: coral;'>
	    <th>S.No.</th>
		<th>Course Code</th>
		<th>Course Name</th>
		<th>File Name</th>
		<th>Preview</th>
		<th>Download</th>
		<th>Delete</th>
	   </tr>";
	 $i=1;
	 while($row2 = $result2->fetch_assoc())
	 {
		 $filepath = "uploadedfiles/" . $row2['filename'];
		 echo"<tr>
		       <td><b>$i.<b></td>
			   <td>$row2[cc]</td>
			   <td>$row2[cn]</td>
			   <td>$row2[filename]</td>
			   <td><a href='$filepath' target='_blank' preview>View</a></td>
			   <td><a href='$filepath' download>Download</a></td>
			   <td><form onsubmit='return confirming()'  method='post' >
			     <button type='submit' name='delete' class='delete' value='$row2[filename]' style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			    </form>
		       </td>
			  </tr>";
		 $i=$i+1;
	 }
	 echo"</table></center>";
 }
 else
 {
 echo" 
   <br><h2>Question papers:-</h2>
   <p style='color:#cccccc; font-size:40px; text-align: center;' >Files are not available</p> ";
 }
 $reg3="C-23";
 $type3="notes";
 $sql3 = "SELECT * FROM files WHERE regulation= '$reg3' and type= '$type3' and branch= '$branch' and semester= '$semester' ORDER BY cc ";
 $result3=$conn->query($sql3);
 if($result3->num_rows > 0)
 {
	 echo"
	 <h2>C-23 Regulation:-</h2><br>
      <center><table border=1 style= 'background-color:white; border-collapse: collapse;'>
	   <tr style='background-color: coral;'>
	    <th>S.No.</th>
		<th>Course Code</th>
		<th>Course Name</th>
		<th>File Name</th>
		<th>Preview</th>
		<th>Download</th>
		<th>Delete</th>
	   </tr>";
	 $i=1;
	 while($row3 = $result3->fetch_assoc())
	 {
		 $filepath = "uploadedfiles/" . $row3['filename'];
		 echo"<tr>
		       <td><b>$i.<b></td>
			   <td>$row3[cc]</td>
			   <td>$row3[cn]</td>
			   <td>$row3[filename]</td>
			   <td><a href='$filepath' target='_blank' preview>View</a></td>
			   <td><a href='$filepath' download>Download</a></td>
			   <td><form onsubmit='return confirming()'  method='post' >
		        <button type='submit' name='delete' class='delete' value='$row3[filename]' style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			    </form>
		       </td>
			  </tr>";
		 $i=$i+1;
	 }
	 echo"</table></center>";
 }
 else
 {
 echo" 
   <br><h2>C-23 Regulation:-</h2>
   <p style='color:#cccccc; font-size:40px; text-align: center;' >Files are not available</p> ";
 }
 $reg4="C-23";
 $type4="questionpaper";
 $sql4 = "SELECT * FROM files WHERE regulation= '$reg4' and type= '$type4' and branch= '$branch' and semester= '$semester' ORDER BY cc ";
 $result4=$conn->query($sql4);
 if($result4->num_rows > 0)
 {
	 echo"
	 <h2>Question papers:-</h2><br>
      <center><table border=1 style= 'background-color:white; border-collapse: collapse;'>
	   <tr style='background-color: coral;'>
	    <th>S.No.</th>
		<th>Course Code</th>
		<th>Course Name</th>
		<th>File Name</th>
		<th>Download</th>
		<th>Preview</th>
		<th>Delete</th>
	   </tr>";
	 $i=1;
	 while($row4 = $result4->fetch_assoc())
	 {
		 $filepath = "uploadedfiles/" . $row4['filename'];
		 echo"<tr>
		       <td><b>$i.<b></td>
			   <td>$row4[cc]</td>
			   <td>$row4[cn]</td>
			   <td>$row4[filename]</td>
			   <td><a href='$filepath' target='_blank' preview>View</a></td>
			   <td><a href='$filepath' download>Download</a></td>
			   <td><form onsubmit='return confirming()'  method='post' >
		        <button type='submit' name='delete' class='delete' value='$row4[filename]' style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			    </form>
		       </td>
			  </tr>";
		 $i=$i+1;
	 }
	 echo"</table></center><br><br> 
          <hr>
          <center><img src='thanks.png' height='55' ></center></body></html>;";
 }
 else
 {
 echo" 
   <br><h2>Question papers:-</h2>
   <p style='color:#cccccc; font-size:40px; text-align: center;' >Files are not available</p><br><br> 
   <hr>
   <center><img src='thanks.png' height='55' ></center></body></html>";
 } 	
 $conn->close();
?>