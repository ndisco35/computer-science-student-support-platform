<?php
        require BASE_PATH. "model/dbcon.php";
        if(isset($_GET['id'])){
            $id= $_GET['id'];
$sql= "SELECT * FROM project_tb WHERE Project_id ='$id'";
$sqlrun= ($con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $titles= htmlentities( $row['Project_title']);
          $id= htmlentities($row['Project_id']);
        $body= $row['Body'];
        $views= $row['Views'];
        $level= $row['Level'];
    }
 }
          }

$update= "UPDATE `project_tb` SET Views= Views + 1 WHERE Project_id ='$id'";
$Updaterun= ($con->query($update));
      ?>
<!DOCTYPE html>

<html>
<title>cshelpa project materials</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
 <base href="/cshelpa">
 <link rel="stylesheet" href="view/css/pages.css" type="text/css" />
 <link rel="stylesheet" href="view/css/style.css" type="text/css" />
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 <script src="jquery.js"></script>
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
<style type="text/css">
  body{background-color: white;}
  .gadgets{height: auto;}
  .topics{height: auto;}
  .page-item{
  
    cursor: pointer;}
</style>
</head>
<body>
  <!-- top menu starts -->
  <nav class="topmenu">
<div class="header-tap"><div>
        <a href="projectlist.php" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title" style="color:white"></i> &nbsp;&nbsp;Home</a></div>
 <div class="page-title">/Project Materials</div>
</div></nav>
  <!-- top menu ends -->
    <!-- body section starts -->

    <div class="content-wrapper">

      <div class="topics" id="" style="text-align: justify;padding:5px;">
        <center><h6><b> <?php
       echo $titles;
       ?></b></h6></center><br>
       <b>
       <table cellspacing="20">
         <tr>
           <td>LEVEL:</td><td><?php
       echo $level;
       ?></td></tr>
       <tr>
            <td>PROJECT ID :</td><td><?php
       echo $id;
       ?></td></tr>
            <tr> <td><i class="fa fa-eye "></i>:</td><td><?php
       echo $views;
       ?></td>
         </tr>
       </table></b><br>

       <?php
       echo $body;
       ?>

   <p style="color:red;margin-top: 20px;">To get the complete materials for this topic, click the button below</p>

<a href="initiate_payment.php?id=<?php
       echo $id;
       ?>"  class="btn btn-success">Download complete material here</a>    
</div>

  <div class="gadgets">

<div class="latest-topic" id="latest-topics">
 
          
</div>


<div class="latest-topic"><br><br>
  <p style="display: block;background-color: darkgreen;color:white;padding:5px 7px;width:200px;"> POPULAR TOPICS</p>
   <?php
    include BASE_PATH."model/paginationClass.php";
    // Initiatie class
    $pagination_Object = new paginationClass();
    // Save membership info
      $pagination_Object->Project_pagination();
  
    ?>
</div>
       </div>
     </div>

<!-- footer start -->
<nav style="margin:0; text-align: center;width:100%;color:white;background-color:#023020;height: 230px;">
   <p><h1>CS~HELPA</h1><br>
    Meeting Your Academic Needs</p>
 
 
                <h6>Support Lines:</h6><br>
     <p>(+234)-8029249734  09080041485</p>

   
<br>
 
       <p>CopyRight © CSHELPA 2023</p>
    </nav>
     <script src="/cshelpa/controller/requestpagination.js"></script>

</body>