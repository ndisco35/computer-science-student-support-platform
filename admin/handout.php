<!DOCTYPE html>

<html>
<title>cshelpa handout form</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
  
 
 <link rel="stylesheet" href="../view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="../view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="../view/awesome font/css/font-awesome.min.css">
 <script src="../view/jquery.js"></script>
 <style type="text/css">
body{
   background-image:url('../view/images/form.jpg');
   background-size:cover;

background-position: center;

background-attachement:fixed;

background-repeat:no-repeat;

}
.input-txt{height:35px;}
 </style>
 </head>
 <body>

<div class="form-wrapper" style="height: 550px;">

<div class="form-header"><div>
      <a href="admin_dashboard.php" class="icon-a frm-title" 
 ><i class="fa fa-dashboard frm-title"></i> &nbsp;&nbsp;Dashboard</a></div>
 <div><h5 style="color:green;" class="frm-title">/ Upload Handout</h5></div>
</div><br>
<!-- input controls start -->
<div class="form-controls">
   <form  id="courseForm">
<label class="input-label">
   Course Title
</label><br>
<input type="text" name="cTitle" id="cTitle" class="input-txt" required/></div><br>
<div class="form-controls">
<label class="input-label">
   Course code
</label><br>
<input type="text" name="cCode" id="cCode" class="input-txt" required/></div><br>

<div class="form-controls">
<label class="input-label">
   Level
</label><br>
<select name="cLevel" id="cLevel" class="input-txt" required/>
<option>LEVEL-400</option>
<option>LEVEL-300</option>
<option>LEVEL-200</option>
<option>LEVEL-100</option>
<option>HND1</option>
<option>HND2</option>
<option>ND1</option>
<option>ND2</option></select>

</div><br>

<div class="form-controls">
<label class="input-label">
   Semester
</label><br>
<select name="cSemester" id="cSemester" class="input-txt" required/>
<option>Select-semester</option>
<option>FIRST</option>
<option>SECOND</option></select>
</div><br>
<div class="form-controls">
<label class="input-label">
   Uplaod document
</label><br>
<input type="file" name="cDoc" id="cDoc" class="input-txt" required/></div><br>


<center>
<button class="btn btn-success" id="course-btn" style="width:200px;">Upload</button></center>
</form>
</div>
<script src="../controller/AjaxRequest.js"></script>
<!-- input controls ends -->
 </body>
 </html>

