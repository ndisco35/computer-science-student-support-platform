<?php
   
         include "../model/dbcon.php";
    
    
if(isset($_POST['search'])){
$id = $_POST['id'];
    $sql= "SELECT * FROM project_tb WHERE Project_id ='$id'";
$sqlrun= ($con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $link= htmlentities( $row['Download_link']);
          $id= htmlentities($row['Project_id']);
   echo '<div class="message" id="message">
   <span style="color:red;font-size:20px;float:right;cursor: pointer;" onclick="Close();">X</span><br><br>
   <span style="margin-right:15px;">'.$id.'</span> <span>'.$link.'</span>
   <button class="copyText btn btn-success" id="'.$link.'"><i class="fa fa-copy " style="margin-left:5px;">Copy</i></buton>
</div> ';
    }
   
 }
  else{
      echo "<script>alert('Invalid project id !')</script>";
    }
}

    ?>
    


<!DOCTYPE html>

<html>
<title> cshelpa search topic</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />

 
 <link rel="stylesheet" href="../view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="../view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="../view/awesome font/css/font-awesome.min.css">
 <script src="../view/jquery.js"></script>
 <style type="text/css">
.message{position:fixed;
   margin-top:10px;
   width:90%;
   z-index: 2;
   margin-left:10px;
   border-style: solid;
   border-width: 1px;
   text-align: justify;

}
 </style>
 </head>
 <body>


<div class="form-wrapper" style="height:150px;" id="reg-form">

<div class="form-header" ><div>
      <a href="admin_dashboard.php" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title"></i> &nbsp;&nbsp;Back</a></div>
 </div>

   <form id="MemberlogForm" method="POST">
<label class="input-label">
   Project ID
</label><br>
<input type="text" name="id"   id="id" class="input-txt pin" style="height:33px;" placeholder="Enter project id .." required/> <br><br>


<center>
<button class="btn btn-success"  name= "search" style="width:200px;" id="login-btn">Proceed >></button></center>
</form>
</div>
<!-- input controls ends -->
<!-- options tap starts -->



<!-- footer start -->
<nav style="margin:0; text-align: center;width:100%;color:white;background-color:#023020;height: 230px; margin-top: 220px;">
   <p><h1>CS~HELPA</h1><br>
    Meeting Your Academic Needs</p>
 
 
                <h6>Support Lines:</h6><br>
     <p>(+234)-8029249734  09080041485</p> <span>CopyRight © CSHELPA 2023</span>

 
 
       
    </nav>

     <script type="text/javascript">
  function CopyText(txt){
  const tempinput= document.createElement('input');
  tempinput.value= txt;
  document.body.appendChild(tempinput);
  tempinput.select();
  document.execCommand('copy');
  document.body.removeChild(tempinput);
  alert('Copied !');
}
 $(document).on("click",".copyText",function(){
        var txt= $(this).attr("id");
        CopyText(txt);
    });

 function Close(){
   var card= document.getElementById("message");
   card.style.display="none";
 }
</script>
 </body>
 </html>

