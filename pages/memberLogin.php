<?php
    include BASE_PATH. "model/dbcon.php";
   // session_start();
      include BASE_PATH. "model/cshelpaClass.php";
    // Initiatie class
    $cshelpa_Object = new cshelpaClass();
    $request_type=$_GET['request_type'];
   // $request_type=$_GET['request_type'];
      if(isset($_SESSION['contenType'])&& $request_type=='q'){
        header("Location: ".BASE_URL."view/pastquestion");
     }
     else if(isset($_SESSION['contenType'])&& $request_type=='c'){
      header("Location:".BASE_URL."view/courehandout");
  }
 if(isset($_POST['reg-btn'])){
        $cshelpa_Object->Login($_POST);

    }
    ?>

<!DOCTYPE html>

<html>
<title> cshelpa membership login-form</title>
  <head>
    <base href="/cshelpa/">
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />

 
 <link rel="stylesheet" href="view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
 <script src="view/jquery.js"></script>
 <style type="text/css">
body{
   background-image:url('images/form.jpg');
   background-size:cover;

background-position: center;

background-attachement:fixed;

background-repeat:no-repeat;

}
.input-txt{
width:97%;
height: 40px;
 border: 1px solid #ccc;
 padding: 12px;
      border-radius: 5px;
 box-shadow: 0 0 5px rgba(25, 225, 0, 0.2);
      transition: 0.3s;
}
.input-txt:focus,
    select:focus {
      outline: none;
      box-shadow: 0 0 10px rgba(25, 225, 0, 0.4);
    }
 </style>
 </head>
 <body>

<div class="form-wrapper" style="height:250px;" id="reg-form">

<div class="form-header" ><div>
      <a href="home" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title"></i> &nbsp;&nbsp;Back</a></div>
 </div>
<p style="color:green">Enter your unique access pin (UAP) to proceed</p>
<!-- input controls start -->
<div class="form-controls">
   <p id="error" style="color:red;"><span><?php echo $_SESSION['response'];?></span> </a></p>
   <form id="MemberlogForm" method="POST">
<label class="input-label">
   Access Pin
</label><br>
<input type="password" name="accessPin"   id="accessPin" class="input-txt pin" style="height:30px;" placeholder="Enter pin.." required/></div><br>


<center>
<button type="submit" name="reg-btn" class="btn btn-success" style="width:200px;" id="login-btn">Proceed >></button></center>
</form>
<p>You don't have access pin? <span> <a href="registration">Register here</a> </span>  </p>
</div>
<!-- input controls ends -->
<!-- options tap starts -->
<div class="message" id="message" style="height:230px;border-style: solid;border-width: 1px;">
<p style="color:green;font-weight:bold;font-size: 17px;">Continue to <i class="fa fa-arrow-down frm-title"></i></p>
<div class="option-tap"><a href="/cshelpa//view/courehandout.php" style="color:green">
   <div class="option-item">
      <i class="fa fa-bookmark icons"></i><br>
       &nbsp;&nbsp;Course Handouts</a>

   </div>
   <a href="/cshelpa//view/pastquestion.php" style="color:green">
   <div class="option-item">
        <i class="fa fa-cubes icons"></i><br>
       &nbsp;&nbsp; Examination Past Questions</a>

   </div>
</div>

</div><br><br>
<!-- footer start -->
<nav style="margin:0; text-align: center;width:100%;color:white;background-color:#023020;height: 230px;">
   <p><h1>CS~HELPA</h1><br>
    Meeting Your Academic Needs</p>
 
 
                <h6>Support Lines:</h6><br>
     <p>(+234)-8029249734  09080041485</p> <span>CopyRight © CSHELPA 2023</span>

 
 
       
    </nav>
<script type="text/javascript">

  
$("#message").hide();
//$("#error").hide();
</script>
<script src="/cshelpa/controller/AjaxRequests.js"></script>
 </body>
 </html>

