<!DOCTYPE html>

<html>
<title>cshelpa question form</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
 
 <link rel="stylesheet" href="../view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="../view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="../view/awesome font/css/font-awesome.min.css">
 <script src="../view/jquery.js"></script>
 <style type="text/css">
body{
   background-image:url('images/form.jpg');
   background-size:cover;

background-position: center;

background-attachement:fixed;

background-repeat:no-repeat;

}
.input-txt{height:35px;}
 </style>
 </head>
 <body>

<div class="form-wrapper" >

<div class="form-header"><div>
      <a href="admin_dashboard.php" class="icon-a frm-title" 
 ><i class="fa fa-dashboard frm-title"></i> &nbsp;&nbsp;Dashboard</a></div>
 <div><h5 style="color:green;" class="frm-title">/ Upload P.Question</h5></div>
</div><br>
<!-- input controls start -->
<div class="form-controls">
   <form id="questionForm">
<label class="input-label">
   Course Title
</label><br>
<input type="text" name="qTitle" id="qTitle" class="input-txt" required/></div><br>

<div class="form-controls">
<label class="input-label">
   Level
</label><br>
<select name="qLevel" id="qLevel"  class="input-txt" required/>
<option>Select-Level</option>
<option>LEVEL400</option>
<option>LEVEL300</option>
<option>LEVEL200</option>
<option>LEVEL100</option></select>

</div><br>

<div class="form-controls">
<label class="input-label">
   Uplaod document
</label><br>
<input type="file" name="qDoc" class="input-txt" required/></div><br>


<center>
<button class="btn btn-success" id="q-btn" style="width:200px;">Upload</button></center>
</form>
</div>
<script src="../controller/AjaxRequest.js"></script>
<!-- input controls ends -->
 </body>
 </html>

