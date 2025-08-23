<?php
 session_start();
 if(isset($_POST["branch"]))
 {
    $_SESSION["branch"]=$_POST["branch"];
 echo"
 <!DOCTYPE html>
 <html>
  <head>
   <title>branch session</title>
  </head>
  <body style='background-color: #f2f2f2'>
   <p1 style='position: fixed; top: 40%; transform: translatey(-50%); left: 50%; transform: translatex(-50%); color:#cccccc; font-size:44px' >Select the Semester</p1>
   <script>
    let sembutt = parent.frames['semesters'].document.querySelectorAll('.sem');
	sembutt.forEach(sem => {
		                    sem.disabled= false;
							sem.classList.add('enable');
						    });
   </script>
  </body>
 </html>";
 }
 else
 {
 echo"
 <!DOCTYPE html>
 <html>
  <head>
   <title>branch session</title>
  </head>
  <body style='background-color: #f2f2f2'>
   <p1 style='position: fixed; top: 40%; transform: translatey(-50%); left: 50%; transform: translatex(-50%); color:#cccccc; font-size:44px' >Select the Branch</p1>
   <script>
    let sembutt = parent.frames['semesters'].document.querySelectorAll('.sem');
	sembutt.forEach(sem => sem.classList.remove('active'));
	sembutt.forEach(sem => {
		                    sem.disabled= true;
							sem.classList.remove('enable');
						    });
	let branchbutt = parent.frames['branch'].document.querySelectorAll('.branch');
	branchbutt.forEach(branch => branch.classList.remove('active'));
   </script>
  </body>
 </html>";
 }
?>