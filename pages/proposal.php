<!DOCTYPE html>

<html>
<title>cshelpa proposal  form</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
  
  <base href="/cshelpa/">
 <link rel="stylesheet" href="view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
 <script src="view/jquery.js"></script>
 <style type="text/css">

.input-txt{
width:97%;
height: 33px;
}
 </style>
 </head>
 <body>

<div class="form-wrapper" style="height: 880px;" id="contact-form">

<div class="form-header" ><div>
      <a href="home" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title"></i> &nbsp;&nbsp;Back</a></div>
 </div>
 <center><p><h6> <b>Software Development Request </h6></b></p></center>
<br>
<p id="alertMsg"><b>Your Request has been received <i class="fa fa-check"></i></b></p>
<!-- input controls start -->
<div class="form-controls">
   <form  id="proposalForm">
<label class="input-label">
   Name
</label><br>
<input type="text" name="Fullname" id="Fullname" class="input-txt" required/></div><br>
<input type="hidden" name="txt" id ="txt" value="">
<div class="form-controls">
<label class="input-label">
   Email
</label><br>
<input type="email" name="email" id ="email"  class="input-txt" required/></div><br>

<div class="form-controls">
<label class="input-label">
   Owner
</label><br>
<select name="ownerType" id ="ownerType" class="input-txt" required/>
<option>Individual</option>
<option>Group</option>
<option>Company</option>
</select>

</div><br>


<div class="form-controls">
<label class="input-label">
   Product Type
</label><br>
<select name="productType" id="productType" class="input-txt" required/>
<option>Blog</option>
<option>Landing page</option>
<option>Mobile</option>
<option>Web Application</option>
<option>Mobile</option>
<option>Investment site</option>
<option>Ecommerce</option>
</select></div><br>

<div class="form-controls">
<label class="input-label">
   Produt Purpose 
</label><br>
<select name="productpurpose" id="productpurpose" class="input-txt" required/>
<option>Academic</option>
<option>Business & Ecommerce</option>
<option>Private Use</option>
<option>Church</option>
<option>Company</option>
</select></div><br>

<div class="form-controls">
<label class="input-label">
   Comment
</label><br>
<textarea name="comment" id="comment" class="input-txt"  rows="10" cols="30" placeholder="Enter short messgae here" required/>

</textarea>

</div><br>
<center>
<button class="btn btn-success" style="width:200px;" id="proposal-btn">Send</button></center>
</form>
</div>
<!-- input controls ends -->

<script type="text/javascript">

$("#alertMsg").hide();
</script>
<script src="/cshelpa/controller/AjaxRequest.js"></script>
 </body>
 </html>

