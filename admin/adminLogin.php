  
<!DOCTYPE html>

<html>
<title>Admin login</title>
  <head>
    <?php
  include "../model/cshelpaClass.php";
    // Initiatie class
    $cshelpa_Object = new cshelpaClass();

    if(isset($_POST['admin-btn'])){
      $cshelpa_Object-> adminLogin($_POST);
    
    }

?>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
  
 
 <link rel="stylesheet" href="../view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="../view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="../view/awesome font/css/font-awesome.min.css">
 <script src="../view/jquery.js"></script>
 <style type="text/css">
body{
   background-image:url('../view/images/14.jpeg');
   background-size:cover;

background-position: center;

background-attachement:fixed;

background-repeat:no-repeat;

}
 </style>
 </head>
 <body>

<div class="form-wrapper admin-wrapper" style="height: 300px; background:none;margin-top:50px;" id="Admin-form"><center>
<p style="color:white">Login To Dashboard</p></center>
<!-- input controls start -->
<div class="form-controls">
   <form method="POST">
<label class="input-label">
  <i class="fa fa-user" style="color:white;"></i><span style="color:white;"> Username</span>
</label><br>
<input type="Username" name="username" id ="username" class="input-txt users" required/></div><br>
<div class="form-controls">
<label class="input-label">
   <i class="fa fa-lock" style="color:white;"></i><span style="color:white;"> Password</span>
</label><br>
<input type="password" name="password" id ="password" class="input-txt users" required/></div><br>


<center>
<button type = "submit" class="btn btn-success" style="width:200px;" id="admin-btn" name="admin-btn">Proceed >></button></center>
</form>
</div>
<script type="text/javascript">
   // slide down for more options for dashboar

</script>


 </body>
 </html>

