<?php
    include BASE_PATH. "model/dbcon.php";

    session_start();
    $output='';
    $sql_run='';
     $sql='';
     if(!(isset($_SESSION['contenType']))){
        header("Location:".BASE_URL."pages/error");
     }
     else{
    $contentType= $_SESSION['contenType'];
  }
    ?>
<!DOCTYPE html>

<html>
<title>cshelpa course materials</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />

 
 <link rel="stylesheet" href="css/pages.css" type="text/css" />
 <link rel="stylesheet" href="css/style.css" type="text/css" />
 <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="awesome font/css/font-awesome.min.css">
<style type="text/css">
</style>
</head>
<body>
  <!-- top menu starts -->
  <nav class="topmenu">
<div class="header-tap"><div>
        <a href="../index.php" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title" style="color:white"></i> &nbsp;&nbsp;Home</a></div>
 <div class="page-title">/ Course Materials</div>
</div></nav>
  <!-- top menu ends -->
    <!-- body section starts -->

    <div class="course-wrapper"><center>
      <h5>COMPUTER SCIENCE COURSE MATERIALS</h5></center>
      <div class="search-controls">
        <p><b>Use the advanced search field below to filter course materials</b></p>

       
         
         
          
<?php
$output.=' <form method="POST">';
$output.='<span>Level:</span><br>';
$output.='<select name="Level"> ';
if($contentType=="Polytechnic"){
 $output.='
            <option>HND2</option> 
          <option>HND1</option>
        <option>ND2</option>
      <option>ND1</option>';}
      
     else if($contentType=="University"){  
       $output.='<option>LEVEL-400</option> 
          <option>LEVEL-300</option>
        <option>LEVEL-200</option>
      <option>LEVEL-100</option>
      ';}
      $output.='</select> <br><br>';

      $output.=' <span>Semester:</span><br> <select name="semester"> <option>FIRST</option> 
          <option>SECOND</option>
        </select>';
       $output.=' <input type="submit" class="btn btn-danger" name="search" value="Search"><br> ';
       $output.=' </form>';
$output.='<span style="color:red;">Hints:</span>Tap on dowmolad icon to download courses';

      ?> 

      
        

      
      </div>
<div class="course-display">

  <?php
  
    if(isset($_POST['search'])){
    
      $level = $_POST['Level'];
      $semester = $_POST['semester'];
       $sql = "SELECT * FROM course_tb WHERE Course_level ='$level' AND Course_semester='$semester'";
            $sql_run = $con->query($sql);
if($sql_run->num_rows >  0){
            $output.='<table class="table table-striped">
  <tr>
  <th>Course Code</th>
  <th>Level</th>
  <th>Semester</th>
  <th>Download</th></tr>
  <tr>';
                 while ($row= $sql_run->fetch_assoc()) {
        $code= $row['Course_code'];
        $level= $row['Course_level'];
        $semester= $row['Course_semester'];
        $download= $row['Course_document'];
$output.=' <tr>
    <td>'.$code.'</td>
    <td>'.$level.'</td>
    <td>'.$semester.'</td>
    <td><a href="../model/'.$download.'" download><i class="fa fa-download "></i></a></td>
  </tr>';
        
    }
       $output.=' </table>';    

}

    }
    // 
  else{
     
      if($contentType=="University"){
     $sql = "SELECT * FROM course_tb WHERE Course_level = 'LEVEL-100' AND Course_semester='FIRST'";
            $sql_run = $con->query($sql);
if($sql_run->num_rows >  0){
            $output.='<table class="table table-striped">
  <tr>
  <th>Course Code</th>
  <th>Level</th>
  <th>Semester</th>
  <th>Download</th></tr>';
                 while ($row= $sql_run->fetch_assoc()) {
        $code= $row['Course_code'];
        $level= $row['Course_level'];
        $semester= $row['Course_semester'];
        $download= $row['Course_document'];
        
$output.='<tr>
   <td>'.$code.'</td>
    <td>'.$level.'</td>
    <td>'.$semester.'</td>
    <td><a href="../model/'.$download.'" download><i class="fa fa-download "></i></a></td>
  </tr>';
        
    }
       $output.='</table>';    


 
          }


  }
// next for polytechinxc
 
     else if($contentType=="Polytechnic"){
     $sql = "SELECT * FROM course_tb WHERE Course_level = 'ND1' AND Course_semester='FIRST'";
            $sql_run = $con->query($sql);
if($sql_run->num_rows >  0){
            $output.='<table class="table table-striped">
  <tr>
  <th>Course Code</th>
  <th>Level</th>
  <th>Semester</th>
  <th>Download</th></tr>';
                 while ($row= $sql_run->fetch_assoc()) {
        $code= $row['Course_code'];
        $level= $row['Course_level'];
        $semester= $row['Course_semester'];
        $download= $row['Course_document'];
        
$output.='<tr>
   <td>'.$code.'</td>
    <td>'.$level.'</td>
    <td>'.$semester.'</td>
    <td><a href="../model/'.$download.'" download><i class="fa fa-download "></i></a></td>
  </tr>';
        
    }
       $output.='</table>';    


          }


  }

        


  

}
 


 echo $output;
    ?>
  
  

</div>

       </div>

<!-- footer start -->

     <!-- footer ends -->        
     
<!-- footer start -->
<br><br>
<nav style="margin:0; text-align: center;width:100%;color:white;background-color:#023020;height: 230px;">
   <p><h1>CS~HELPA</h1><br>
    Meeting Your Academic Needs</p>
 
 
                <h6>Support Lines:</h6><br>
     <p>(+234)-8029249734  09080041485</p> <span>CopyRight © CSHELPA 2023</span>

 

       
    </nav>
</body>