


<!DOCTYPE html>

<html>
<title>cshelpa project materials</title>
  <head>
    <base href='/cshelpa/'>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
 
 <link rel="stylesheet" href="view/css/pages.css" type="text/css" />
 <link rel="stylesheet" href="view/css/style.css" type="text/css" />
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 <script src="view/jquery.js"></script>
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
<style type="text/css">
  body{background-color: white;}
  .gadgets{height: auto;}
  .topics{height: auto;}
  .page-item{
  
    cursor: pointer;}
    a:hover{text-decoration: none;
      background-color: none;

    }
    
</style>
</head>
<body>
  <!-- top menu starts -->
  <nav class="topmenu">
<div class="header-tap"><div>
  
        <a href="../index.php"  class="icon-a frm-title "><i class="fa fa-arrow-left frm-title" style="color:white"></i> &nbsp;&nbsp;Home</a></div>
 <div class="page-title">/Project Materials</div>
</div></nav>
  <!-- top menu ends -->
    <!-- body section starts -->

    <div class="content-wrapper">
      <div class="topics" id="topics">
      
</div>

  <div class="gadgets">

<div class="latest-topic" id="latest-topics">
 
          
</div>


<div class="latest-topic"><br><br>
  <p style="display: block;background-color: darkgreen;color:white;padding:5px 7px;width:200px;"> POPULAR TOPICS</p>
   <?php
    require BASE_PATH."model/paginationClass.php";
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
     <script src="../controller/requestpagination.js"></script>
<script type="text/javascript">
  function BACK(){
    window.history.back();
  }

</script>
</body>