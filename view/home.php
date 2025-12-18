
<?php

    require  BASE_PATH. "model/dbcon.php";
   // keeping visitors records 
   $ip = $_SERVER['REMOTE_ADDR'];
$visit_date = date("Y-m-d");
             
           // checking if user already exit
            $select= "SELECT * FROM visitors_tb WHERE Ip_address ='$ip'";
             $select_run = $con->query($select);
             if($select_run->num_rows > 0){
              // dont save
             } else{
                
             $consql = "INSERT INTO visitors_tb(Ip_address,Date_visit)
                        VALUES(?, ?)";
                $stmt = $con->prepare($consql);
                $stmt->bind_param("ss",$ip,$visit_date);
                $stmt->execute();
                }
            
         //echo md5('Ndifon2024@Cshelpa');
        

    ?>


<!DOCTYPE html>

<html lang ="en" dir ="itr">

<head>
 <meta charset ="utf-8">
  <base href="/cshelpa/">
<title>Computer science project materials and course handouts available at cshub</title>
 <link rel ="stylesheet" href="plugins/styles.css">
 <link rel ="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap">
<link rel ="stylesheet" href="plugins/styles.css">
 
<link rel ="stylesheet" href="plugins/responsive.css">

 <link rel="stylesheet" href="view\css\bootstrap.css">

<link rel="stylesheet" href="view\css\bootstrap-reboot.min.css">
    
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">

 <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 
<meta name="description" content="cshub is an online platform that provides computer science Final Year Project materials, course handout, past questions and assignment support for computer science students"/>

 <script src="view/jquery.js"></script>
  <script src="view/plugins/lazyload.js"></script>
 
<link  rel="stylesheet" href="view/css/style.css">
<style type="text/css">
body{
    font-family: Roboto;
}
.logo{
 color: green;
float:left;
padding: 0px 5px;
 line-height:65px;

font-size:30px;
 font-weight:bold;
 }
  .lazy-content {
  opacity: 0; /* Initially hide the lazy content */
  transform: translateX(50px); /* Move it down a bit to create a fade-in effect */
 transition: opacity 0.5s, transform 0.7s;
}
.btnsrch{background: inherit;

line-height:25px;

border-width:1px;

border-color:white;

border-radius:5px;

border-style:solid;

color:white;

font-family: Roboto;

font-size:10px;

width:80px;
margin-left:500px;
float:left;}
 
 /* intro section */
 
.intro-sec{background-image:url('images/bg.jpg');

background-size:cover;

background-position: center;

background-attachement:fixed;

background-repeat:no-repeat;

height:600px;

width:100%;

padding-top:180px;

text-align: center;

margin-bottom:30px;
}


.intro-text{
color:white;

font-weight:bold;

font-family:Roboto;
font-size:25px;
width:100%;

text-align: center
word-break:break-all;
overflow-wrap:beak-word;
}


h4,h5,h1,h6{display:inline-block;

background:none;}




.content{font-size:11px;

width:50%;

font-size:18px;

color:white;
text-align: center;

font-family:Roboto;}


.btnmore{
color:white;

border-radius:15px;

text-space:0;
border-color:green;

border-width:0px;

height:40px;
width:100px;

padding:2px;

margin-top:10px;

font-family:Roboto;
}


/* socials */
.socials{width:100%;

height:200px;

text-align:center;

text-overflow: hidden;

color:white;
padding-top:20px;

padding-bottom:10px;
font-size:20px;

background:url('images/group.jpg'); 
background-size:cover;

background-position: center;

background-attachement:fixed;

background-repeat:no-repeat;

}




/* preloading formating*/

.loader-wrapper{
width:100%;

height:100%;

position:fixed;

content-align:center;

vertical-align:middle;

z-index:1000;

background:white;
top:0px;
display: none;
}


.loader-icon{height:160px;

width:160px;
top: 50%;

        left: 50%;

       margin-top: -80px;
 
       margin-left: -80px;

       
  background:url('images/cslogo.jpg');
  
background-size:100% auto;

  background-repeat:no-repeat;

        position: fixed;
  animation-name: mymove;

  animation-duration:4s;
 
 animation-iteration-count:infinite;
}

@keyframes mymove{
 20%{width:20px;

 opacity:0.8;
 height:20px;}

 50%{width:80px;
 height:80px;}


 
 }
 
#lw{display:block;}
 
 
 @media screen and (max-width:700px)
{
 .logo{margin-left:2px;
    float:left;
    font-weight: bold;
 font-size:20px; }
.contact{margin-left:2px;
 float:left;
 line-height:30px;font-size:13px;}

 .content{font-size:15px;

 width:95%;
 color: white;}
 .intro-sec{background-image:url('images/bg.jpg');

}

 }
 .reg-div{float:right;
    display: none;}

/* style for why choose us section */
.choose-item{
    background:white;

border-radius:3px;
width:400px;
    font-size:15px;

    padding:5px;

    height:auto;
margin-left: 10px;
   margin-bottom:20px;

box-shadow:0px 0px 2px 0px silver;
content-visibility:auto;

    text-align:center;

    font-family:Roboto;
    padding: 5px;
}

.container-testy{margin-top:10px;

display:flex;
flex-wrap:wrap;
justify-content:center;
flex-direction:row;
 padding:10px 8px 5px 8px ;
margin-botom:30px;}
.testimony-item{
    background:white;

border-radius:3px;
width:400px;
    font-size:15px;

    padding:5px;

    height:auto;
margin-left: 10px;
   margin-bottom:20px;

content-visibility:auto;

    text-align:center;

    font-family:Roboto;
    padding: 5px;
}
 </style>
 </head>
 
<body>

<!-- page preloader -->
<div class="loader-wrapper" id="lw">
<div class="loader-icon"></div>
</div>

<!-- top menu -->
<nav class="topmenu">
  
  <div class="contact">
      <i class="fa fa-phone" style="font-size:13px;margin-right:5px;"></i>:08029249734 
      <i class="fa fa-envelope" style="font-size:13px;margin-left:5px;margin-right:5px;"></i>:codeberyy@gmail.com 
  </div>
  <div class="reg-div"><button class="btnsrch"><i class="fa fa-user" style="font-size:10px;margin-right:5px;"></i>Register</button></div>
   

</nav>
 
<!-- top menu stop -->


<!-- menu start -->
   <nav>
    <label for="check" class="checkbtn"><i class="fa fa-bars" id="navg"></i></label>
  
 <div class="logo">
       CS~HELPA
   </div>
   
 <ul id="mlist">
    <base href="/cshelpa/">
    <li><a href="home" class="active">HOME</a></li>
    <li><a href="projectlist">PROJECT MATERIALS</a></li>
 
   <li><a href="memberLogin?request_type=c">COURSE HANDOUTS</a>
</li>
   
 <li><a href="memberLogin?request_type=q">PAST QUESTIONS</a></li>

    <li><a href="assingnment">ASSIGNMENT</a></li>
     <li id="more-navg" style="color:#32CD32;">MORE<i class="fa fa-caret-down"></i></li>
 
    
  <div id="more-options">
      <a href="registration" class="more-links">REGISTER</a>

      <hr>
      <a href="contact" class="more-links">CONTACT</a><hr>

      <a href="about" class="more-links">ABOUT</a><hr>

      <a href="home" class="more-links">BLOG</a>
  </div>
</ul>
    </nav>


<!-- menu ends-->

<!-- intro section -->
   
<div class="intro-sec">
 <center><div class="intro-content">
           <div class="intro-text">
PROVIDING RELIABLE ACADEMIC RESOURCES
</div>

<br><div class="content">
CS HELPA offers
 project materials,Course Handouts,Past questions and more for computer science students.<br>
<a href="registration" class="btn btnmore btn btn-success" >Get started</a>
</div>
</dv></center>
</div>
<!-- intro ends -->



<!-- offers start -->

<center><div class="section-description">WHAT WE OFFER</div></center><br>

<div class="offer-container">
 
   <div class="project offer-item lazy-content">
 
   <img src="images/project.jpg" class="d-image" loading="lazy" decoding="async" alt="Computer science project materials"></img>
  
<b> <h6>COMPUTER SCIENCE  PROJECTS</b></h6>

   <p>Project and seminar materials available for downloads . All you need is a valid email or WhatsApp number.</p>
   <a href ="projectlist" class="action btn btn-success" >
      Browse Topics
   </a>
 
  
  </div> 
 
    <div class="course offer-item lazy-content">
      <img src="images/handout.jpg" class="d-image" loading="lazy" decoding="async" alt="computer science course handouts"></img>
 
  <h6><b>COURSE MATERIALS</b></h6>
   <p>You can download Computer based course materials directly from our site with just a click.</p>

   <a href ="memberLogin?request_type=c" class="action btn btn-success" >
      View Courses
   </a>
      
        
    </div> 
    

<div class="question offer-item lazy-content">
  
 <img src="images/pquestion.jpg" class="d-image" loading="lazy" decoding="async" alt="Computer science past questions"></img>

   <h6> <b>PAST QUESTIONS</b></h6>

   <p>We have compiled past questions from various institution to get you well prepared for examination .</p>
    <a href ="memberLogin?request_type=q" class="action btn btn-success" >
      Browse questions
   </a>
        
    </div>
 
 
  <div class="assignment offer-item lazy-content">
   <img src="images/assignment.jpg" class="d-image" loading="lazy" decoding="async" alt="Computer science assignment support services"></img>
 
  <h6><b>ASSIGNMENT SUPPORT</b></h6>
   <p>Are  you chocked with loads of assignments and term papers? then our team can provide support.</p>

   <a href="assingnment" class="action btn btn-success" >
      Send A Request
   </a>
        
    </div>
 

   <div class="software offer-item lazy-content">
 
  <img src="images/development.jpg" class="d-image" loading="lazy" decoding="async" alt="software development for computer science students"></img>
 
  <h6><b> SOFTWARE DEVELOPMENT</b></h6>
 
  <p>We offer software development and data analytic services at affordable price.</p>
   <a href= "proposal" class="action btn btn-success">
      Contact Us
   </a >
        
    </div>
 

   <div class="carrer offer-item lazy-content">
   <img src="images/career.jpg" class="d-image" loading="lazy" decoding="async" alt="Computer science career guide"></img>

   <h6><b>CARREER GUIDE</b></h6>
 
  <p>Computer science is a  wide discipline, hence, proper guide through this field of study is obtainable in this platform.</p>
 
  <a href="career" class="action btn btn-success" >
      Let's Go
   </a>
  
      
    </div>

</div>
<!-- offers stop -->
  

<!-- WHhy choose us start -->

<center><div class="section-description">WHY CHOOSE US!</div></center><br>

<div class="choose-container">
<div class="choose-item lazy-content">
<i class="fa fa-feed choose-icon"></i>
 <br><br>
<h6><b>24/7 ACTIVE SUPPORT TEAM</b></h6>
<p>We do not have working or active hours. Our support team are always available to respond
to you at any given time. Moreover,all the services we offer are 24/7 accessible.
</p>
</div> <br><br>
<div class="choose-item lazy-content">
<i class="fa fa-institution choose-icon"></i>
 <br><br>
<h6><b>RELIABLE INFORMATION</b></h6>
<p>All information on project materials, serminar papers, course handhouts and exam questions, are properly researched
on verified and reliable resources and reference materials.
</p></div> <br><br>


<div class="choose-item lazy-content">
<i class="fa fa-paw choose-icon"></i>
 <br><br>
<h6><b>BEST IN THE GAME</b></h6>
<p>What makes us different in the industry is following up with our client.
we do not just give out our materials,we respond to relateable challanges you might
encounter during your project work and provide appropriate solutions.
</p>
</div>
</div>
<!-- WHhy choose us end -->
 <br><br>


 <!-- testimonies -->


 <center><div class="section-description">WHAT STUDENTS SAY ABOUT US!</div></center><br>
<div class="container-testy" style="margin-bottom: 20px;">
<div class="testimony-item  lazy-content ">
<img src="view/images/user.png" style="width:50px;height:50px;border-radius: 100%; box-shadow: 2px 2px 3px 2px silver;" ></i>
 <br><br>
<h6><b>UKEME INYANG</b></h6>
<p>I passed through tough times surfing the internet for my project
    work , not until a friend of mine told me about cshelpa and then they gave me exactly what i wanted.- <span style="color:darkgreen;font-weight: bold;">From Akwa Poly</span>
</p>
</div> <br><br>
<div class="testimony-item lazy-content">
<img src="view/images/user.png" style="width:50px;height:50px;border-radius: 100%; box-shadow: 2px 2px 3px 2px silver;" ></i>
 <br><br>
<h6><b>QUEEN JUMBO</b></h6>
<p>One good thing about cshelpa is that they don't just give out materils, they are 24/7 available for follow up and provide solutions to challanges faced by their clients-<span style="color:darkgreen;font-weight: bold;">From UNIOSUN</span>
</p></div> <br><br>


<div class="testimony-item  lazy-content" >
<img src="view/images/user.png" style="width:50px;height:50px;border-radius: 100%; box-shadow: 2px 2px 3px 2px silver;" ></i>
 <br><br>
<h6><b>WORDPRAISE</b></h6>
<p>Cshelpa really helped me during my finals and i recommend this amazing platform for every computer science student-
    <span style="color:darkgreen;font-weight: bold;"> From Icotech</span>
</p>
</div></div>

</div>

<!--testimony end-->




<!--social groups-->
<div class="socials container-lg">
 

  
   <p>Join our WhatsApp community group and connect with thousands of computer science students across other campuses.</p> 
   <button class="btn btn-success join">Join Now</button>
</div>


<div class="footer">
 
   <center><h1>CS~HELPA</h1><br>
    Meeting Your Academic Needs</center>
 
<!--social end-->

<!--footer-->
   <div class="links container">
 
      <div class="row">
 

          <div class="linkz col-md-6 col-*">
 

              <h6>Quick Links</h6><br>
                <base href="/cshelpa/">
             <a  href="projectlist">Project Materials</a><br>
 
              <a  href="MemberLogin?request_type=q">Course Handouts</a><br>
 
              <a  href="MemberLogin?request_type=q">Past Questions</a><br>
 
              <a  href="proposal">Software Development</a><br>
  
 <a  href="#">Blog</a>
    
          </div>
  <div class="linkz col-md-6 col-*">

       <h6>More</h6><br>
               <a  href="#">Advertise with Us</a><br>
 
              <a  href="contact">Contact Us</a><br>
 
              <a  href="about">About Us</a><br>
               <a  href="Privacy.html">Privacy Policies</a><br>
 
              <a  href="terms.html">Terms and Conditions</a>
 
             </div> 
      
              <div class="linkz col-md-6 col-*">
 
                <h6>Support Lines:</h6><br>
     <p>(+234)-8029249734  09080041485    
     </p>

     <p>Follow Us On</p>
     <i class="fa fa-facebook media"></i>
 
    <i class="fa fa-twitter media"></i> 
 
      <i class="fa fa-instagram media"></i>

      <i class="fa fa-whatsapp media"></i> </div> 
    </div></div>
    
</div>

<!--footer end-->
 
<nav style="background:#023020;width: 100%;margin-top: 0; color:white"><center><br>
 
       <p>CopyRight © CSHELPA 2023</p>
    </center></nav>
<script> 

    // slide down navigation bar toggle animation

$(document).ready(function(){
  $("#navg").click(function(){
    $("#mlist").slideToggle("slow");

      
    });
  });
 
 // slide down for more links

$(document).ready(function(){
  $("#more-navg").click(function(){
    $("#more-options").fadeToggle("slow");
 
     
    });
  });
</script>
<script>
//script for preloading controller
var loader= document.getElementById('lw');
//loader.style.display="none";
var timer= setInterval(timerController,100);
var c = 0;
//creating timer function
function timerController(){
c=++c;
if(c==45){
loader.style.display="none";
clearInterval(timer);
}
}
</script>

</body>
</html>
 