<?php
 session_start();
 if(!isset($_SESSION["admin"]))
 {
	 header("Location: index.php");
	 exit();
 }
?>
<?php
 function deletef()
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
	 if($_POST['delete'] == 'deleteall')
	 {
	 $delete="DELETE FROM feedback";
	 }
	 else
	 {
	 $delete="DELETE FROM feedback WHERE username= '$_POST[delete]' ";
	 }
	 if($conn->query($delete))
	 {
		 header("Location: psfeedback.php");
	 }
	 else
	 {
		 header("Location: psfeedback.php");
	 }
 }
 if(isset($_POST['delete']))
 {
	 deletef();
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
 $sql="SELECT * FROM feedback";
 $query=$conn->query($sql);
 $rows=$query->num_rows;
 echo"<!DOCTYPE html>
	 <html>
<title>Student Feedbacks</title>	 
<script src='jquery.js'>
  </script>
  <script>
   $(document).ready(function()
    {
	 $('#topbg').hide();
	 $(window).scroll(function()
	 {
	  if(window.scrollY > 0)
	  {
	   $('#topbg').show();
	  }
	  else
	  {
	   $('#topbg').hide();
	  }
     });	  
	});
   function logout()
   {
	   window.location.href = 'plogout.php';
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
   window.onload = function()
   {
	   var button = document.getElementById('feedback');
	   button.classList.add('active');
   };
  </script>
	 <style>
	  table
	  {
		  width: 90%;
		  text-align: center;
	  }
	  th
	  {
		  height: 25px;
		  font-size: 20px;
	  }
	  th, td
	  {
		  border: 1px solid black;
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
		  font-weight: 800;
	  }
	  div.readwave
      {
	  position: fixed;
	  top:0px;
      }
	  div.homeimg
	  {
	  position: absolute;
	  top:0px;
      left: 0px;
	  }
	  div.buttons
	  {
	  position: fixed;
	  top: 20px;
	  right: 20px;
	  }
	 .butt
	 {
	 font-weight: 510;
	 font-size: 15px;
	 color: white;
	 border: 2px solid blue;
	 border-radius: 15px;
	 padding: 5px;
	 background-color: transparent;
	 letter-spacing: 1px;
     }
     .buttons button:not(.active):hover
	 {
	 color: white;
	 border-color: #0000cc;
	 background-color: #0099cc;
	 cursor: pointer; 
     }
	 .active
	 {
     border-color: #0000cc;
	 background-color: #0000cc;
	 font-weight: 750;
	 font-size: 16px;
	 cursor: pointer;
	 color: black;
	 }
	 .topbg
	 {
	 position: fixed;
	 top: 0px;
	 left: 0px;
	 width: 100%;
     background-color: #1a1a1a;
	 height: 68px;
	 }
	 .sticky
     {
	 position: fixed;
     top: 0px;
	 float: right;
	 width: 100%;
     }
     .header
     {
     font-family: 'Lucida sans';
	 margin-left: -8px;
	 margin-right: -8px;
	 border-color: #aaff80;
	 padding-top: 72px;
	 padding-bottom: 4px;
	 background-color: #0099cc;
	 display: grid;
	 grid-template-columns: 46% 16% 29% 9%;
     }
     span
     {
	 font-size: 17px;
	 font-weight: bold;
     }
     .sname
     {
	 width: 300px;
	 white-space: nowrap;
	 overflow: hidden;
	 text-overflow: ellipsis;
     }
     .header button:hover
     {
	 font-weight: 700;
	 cursor: pointer;
	 color: white;
     }
     .lo,.cp
     {
	 font-family: 'Lucida sans';
	 font-size: 15px;
	 color: black;
	 font-weight: 700;
	 border: none;
	 background-color: transparent;
     }
	 .homebg
	 {
	 max-width: 100%;
	 }
	 .fb
	 {
		 max-width: 40vw;
		 height: 55px;
		 overflow: auto;
		 word-wrap: break-word;
		 white-space: normal;
		 text-align: left;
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
	 <body style=background-color: #f2f2f2>
	 <br><br><br><br><br><br><br><br><br><br>
	 <div class='header' id='myHeader' >
	 <div class='sname' ><span >&nbspHi...";echo $_SESSION["admin"];echo" !!</span></div>
	 <a href='pachangepassword.php' ><button class='cp'>Change Password</button></a>
	 <div></div>
	 <button class='lo' onclick='logout()' >Log Out</button>
     </div>  
     <div class='homeimg'>
     <img src='homeimg.jpg' width='3000' height='256' class='homebg' />
     </div>
     <div class='topbg' id='topbg' ></div>  
     <div class='readwave'>
     <img src='Readwave.png' width='260' height='80'/>
     </div>
     <div class='buttons'>
     <a href='pahome.php' class='home' ><button class='butt' >Home</button></a>
     <a href='pabranch.php' class='btn' ><button class='butt'>Branch</button></a>
     <a href='puploadfile.php' class='btn' ><button class='butt'>Upload</button></a>
	 <a href='padmins.php'><button class='butt' >Faculty</button></a>
     <a href='psfeedback.php' class='btn' ><button class='butt' id='feedback'>Student Feedbacks</button></a>
     <a href='paaboutus.php' ><button class='butt' id='aboutus' >About us</button></a>
     </div><br><br>";
 if($rows > 0)
 {
	 if($_SESSION["designation"] == "PRINCIPAL")
	 {
		 echo "<form onsubmit='return confirming()'  method='post'>
	           &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<b><label style='font-size: 20px; color: red;'>To Delete All Feedbacks</label></b>&nbsp&nbsp&nbsp&nbsp&nbsp
		       <button type='submit' name='delete' class='delete' value='deleteall' style= 'border-radius: 10px; border: solid 1px' >Delete All</button>
			  </form><br><br>";
	 }
	 echo"
	 <center><table style= 'background-color:white; border-collapse: collapse;'>
	   <tr style='background-color: coral;'>
	    <th>S.No.</th>
		<th>Student name</th>
		<th>Email</th>
		<th>Pin No.</th>
		<th>Feedback</th>
		<th>Delete</th>
	   </tr>";
	   $i=1;
	 while($data = $query->fetch_assoc())
	 {
		 echo"
		 <tr>
		  <td>$i.</td>
		  <td>$data[fullname]</td>
		  <td>$data[email]</td>
		  <td>$data[pinno]</td>
		  <td style='max-width: 30vw ;'><div class='fb' >$data[feedback]</div></td>
		  <td><form onsubmit='return confirming()'  method='post'>
		       <button type='submit' name='delete' class='delete' value='$data[username]' style= 'border-radius: 10px; border: solid 1px' >Delete</button>
			  </form>
		  </td>
		 </tr>";
		 $i=$i+1;
	 }
	 echo"
	 <script>
     window.onscroll = function() {myFunction()};
     var header = document.getElementById('myHeader');
     var sticky = header.offsetTop;
     function myFunction() 
     {
     if (window.pageYOffset > sticky) 
     {
     header.classList.add('sticky');
     } 
     else 
     {
      header.classList.remove('sticky');
     }
     }
     </script>
	 </table></center></body></html>";
 }
 else
 {
	 echo"
	<br><br><br><br><br>
	<p style='color:#cccccc; font-size:40px; text-align:center;' >No Feedbacks</p>
	</body>
	</html>"; 
 }
 $conn->close();
?>