<!DOCTYPE html>

<html>
<title>cshub project uploading form</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
  <base href="/cshelpa/">
  <title> Admin dashboard</title>
 
 <link rel="stylesheet" href="view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
 <script src="/cshelpa/view/jquery.js"></script>
 <style type="text/css">
body{
   background-image:url('view/images/form.jpg');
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

.lazy-content {
  opacity: 0; /* Initially hide the lazy content */
  transform: translateX(50px); /* Move it down a bit to create a fade-in effect */
 transition: opacity 0.5s, transform 0.7s;
}
 </style>
 <?php
 /*
  include("../model/cshelpaClass.php");
    if(isset($_POST['reg-btn'])){
       
// initiating class
$cshelpa_Object= new cshelpaClass();
$cshelpa_Object->member_registration($_POST);
return 0;
   
}
    */
 ?>
 </head>
 <body>
<div id="dis"></div>
<div class="form-wrapper lazy-content" style="height: 600px;" id="reg-form">

<div class="form-header" ><div>
      <a href="home" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title"></i> &nbsp;&nbsp;Back</a></div>
 </div>
 <center><p><h3> <b> Sign Up Form </h3></b></p></center>
<br>
<p style="color:green">Note: A unique access pin (UAP) will be generated for You after Registration</p>
<!-- input controls start -->
<div class="form-controls">
   <form  id="registrationForm" name="registrationForm">
<label class="input-label">
   Full Name
</label><br>
<input type="text" name="fullname" id="fullname" class="input-txt" required/></div><br>

<div class="form-controls">
<label class="input-label">
   Email
</label><br>
<input type="email" name="email" id="email"  class="input-txt" required/></div><br>

<div class="form-controls">
<label class="input-label">
   Institution
</label><br>
<input type="text" name="Institution" id="Institution"  class="input-txt" required/></div><br>


<div class="form-controls">
<label class="input-label">
   Institution Type
</label><br>
<select name="InstitutionType" id="InstitutionType" class="input-txt" style="padding: 0px;" required/>
 <option value="" disabled selected>Select Institution Type</option>
<option>University</option>
<option>Polytechnic</option>
</select>

</div><br>
<center>
<button class="btn btn-success" style="width:200px;" id="reg-btn" name="reg-btn" >
<div id="loader"> <img src="/cshelpa/pages/ajax-loader.gif"><span style="margin-left: 10px;">Please wait..</span> </div>
Sign Up</button></center>
</form>
</div>
<!-- input controls ends -->
<!-- message starts -->
<div class="message" id="message">
<p style="color:green;font-weight:bold;font-size: 17px;">registration successful!</p>
<h1 id="CODE">
</h1>
<p style="color:black">The Above code is your Unique Access Pin which you can use to access course materilas and Past question on this platform.keep it sceured. A copy of this code has been sent to your Mail </p>
<center>
<a href ="memberLogin" class="btn btn-success" style="width:200px;" id="reg-btn" >OK</a></center>
</div>

<script src="/cshelpa/controller/AjaxRequest.js"></script>
<script type="text/javascript">
 
     document.addEventListener("DOMContentLoaded", function () {
  const lazyContents = document.querySelectorAll(".lazy-content");

  function handleIntersection(entries, observer) {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = 1;
        entry.target.style.transform = "translateX(0)";
        observer.unobserve(entry.target);
      }
    });
  }

  const options = {
    rootMargin: "0px",
    threshold: 0.4, // Adjust this value as needed
  };

  const observer = new IntersectionObserver(handleIntersection, options);

  // Observe each lazy content element
  lazyContents.forEach((lazyContent) => {
    observer.observe(lazyContent);
  });
});

  

</script>
 </body>
 </html>

