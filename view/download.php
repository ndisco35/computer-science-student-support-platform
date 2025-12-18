<?php
        require BASE_PATH."model/dbcon.php";
        if(isset($_GET['download_pin'])){
            $id= $_GET['download_pin'];
$sql= "SELECT * FROM project_tb WHERE Download_code ='$id'";
$sqlrun= ($con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $titles= htmlentities( $row['Project_title']);
          $id= htmlentities($row['Project_id']);
        $level= $row['Level'];
         $doc= $row['Document'];
    }
 }else{
  header("Location:".BASE_URL."pages/error");
 }
          }else{
            header("Location:".BASE_URL."pages/error");
          }
      ?>
<!DOCTYPE html>

<html>
<title>cshelpa assignment</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
 <base href="/cshelpa/">
 
 
 <link rel="stylesheet" href="view/css/pages.css" type="text/css" />
 <link rel="stylesheet" href="view/css/forms.css" type="text/css" />
 <link rel="stylesheet" href="view/css/style.css" type="text/css" />
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
 <script src="jquery.js"></script>
<style type="text/css">
</style>
</head>
<body>
  <!-- top menu starts -->
  <nav class="topmenu">
<div class="header-tap"><div>
        <a href="../index.php" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title" style="color:white"></i> &nbsp;&nbsp;Home</a></div>
 <div class="page-title">/ Assignment Support</div>
</div></nav>
  <!-- top menu ends -->
    <!-- body section starts -->

    <div class="course-wrapper">
        <p>Your payment was successful/confirmed, here are your dowload details</p>
         <b> TOPIC :  <?php
       echo $titles;
       ?> </b>
  <table cellspacing="20">
    
         
         <tr>
           <td>LEVEL:</td><td><?php
       echo $level;
       ?></td></tr>
       <tr>
            <td>PROJECT ID :</td><td><?php
       echo $id;
       ?></td></tr>
           
         
       </table></b><br>
 <center> <a href="/cshelpa/model/<?php
       echo $doc;
       ?>" download       class="btn btn-success downloadz" style="width:200px;height:60px;padding: 15px;"><i class="fa fa-download " style="margin-right:10px"></i>Download Now</a>  </center><br><br>
 
<form>
     <input type = "hidden" name="projectId" id="projectId" value="<?php
       echo $id;
       ?>">   

    </form>
<!-- footer start -->

     <!-- footer ends -->        
     
<br><br>
<nav style="margin-top:280px; text-align: center;width:100%;color:white;background-color:#023020;height: 230px;">
   <p><h1>CS~HELPA</h1><br>
    Meeting Your Academic Needs</p><br>


 
 
                <h6>Support Lines:</h6><br>
     <p>(+234)-8029249734  09080041485</p> <span>CopyRight © CSHELPA 2023</span>

 
 
       
    </nav>
    
    <script src="/cshelpa/controller/AjaxRequest.js"></script>
</body>