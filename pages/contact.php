<!DOCTYPE html>

<html>
<title>cshub project uploading form</title>
  <head>
   <base href="/cshelpa/">
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
  
  <title> Admin dashboard</title>
 <base href="/cshelpa/">
 <link rel="stylesheet" href="view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
 <script src="view/jquery.js"></script>
 <style type="text/css">
.input-txt{
   height: 30px;
}
 </style>
 </head>
 <body>

<div class="form-wrapper" style="height: 710px;" id="contact-form">

<div class="form-header" ><div>
      <a href="home" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title"></i> &nbsp;&nbsp;Back</a></div>
 </div>
 <center><p><h3> <b> Contact Form </h3></b></p></center>
<br>
<p id="alertMsg"><b>Your Message has been Sent <i class="fa fa-check"></i></b></p>
<!-- input controls start -->
<div class="form-controls">
   <form id="contactForm">
<label class="input-label">
   Name
</label><br>
<input type="text" name="fullname" id="fullname" class="input-txt" required/></div><br>
<input type="hidden" name="txt" id ="txt" value="">
<div class="form-controls">
<label class="input-label">
   Email
</label><br>
<input type="email" name="email" id="email" class="input-txt" required/></div><br>

<div class="form-controls">
<label class="input-label">
   Message Body
</label><br>
<textarea name="msgbody" id="msgbody"  rows="10" cols="55" placeholder="Enter short messgae here" required/>

</textarea>

</div><br>
<center>
<button class="btn btn-success" style="width:200px;" id="contact-btn">Send</button></center>
</form>
</div>
<!-- input controls ends -->

<script type="text/javascript">

  $("#alertMsg").hide();
</script>
<script src="/cshelpa/controller/AjaxRequest.js"></script>

 </body>
 </html>

