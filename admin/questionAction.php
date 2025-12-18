<?php
    include "../model/dbcon.php";

    $output='';
    $sql_run='';
     $sql='';
     // deleting couser with link
  if(isset($_GET['question_id'])){
    
      $question_id = $_GET['question_id'];
 $sql = "DELETE FROM questions_tb WHERE Question_code ='$question_id'";
 $execute= $con->query($sql);
 if(!$con->error){
    echo"<script>alert('Past Question deleted !')</script>";
 }
  }
    ?>
<!DOCTYPE html>

<html>
<title>cshelpa Past Question</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />

 
 <link rel="stylesheet" href="../view/css/pages.css" type="text/css" />
 <link rel="stylesheet" href="../view/css/style.css" type="text/css" />
 <link rel="stylesheet" href="../view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="../view/awesome font/css/font-awesome.min.css">
<style type="text/css">
</style>
</head>
<body>
  <!-- top menu starts -->
  <nav class="topmenu">
<div class="header-tap"><div>
        <a href="admin_dashboard.php" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title" style="color:white"></i> &nbsp;&nbsp;Dashboard</a></div>
 
</div></nav>
  <!-- top menu ends -->
    <!-- body section starts -->

    <div class="course-wrapper"><center>
      <h5>COMPUTER SCIENCE PAST QUESTION MATERIALS</h5></center>
      <div class="search-controls">
        <p><b>Use the advanced search field below to filter QUESTION materials</b></p>

       
         
         
          
<?php
$output.=' <form method="POST">';
$output.='<span>Level:</span><br>';
$output.='<select name="Level"> ';
 $output.='
            <option>HND2</option> 
          <option>HND1</option>
        <option>ND2</option>
      <option>ND1</option>
      <option>LEVEL-400</option> 
          <option>LEVEL-300</option>
        <option>LEVEL-200</option>
      <option>LEVEL-100</option>';
      
      $output.='</select> <br><br>';

      $output.=' <span>Semester:</span><br> <select name="semester"> <option>FIRST</option> 
          <option>SECOND</option>
        </select>';
       $output.=' <input type="submit" class="btn btn-danger" name="search" value="Search"><br> ';
       $output.=' </form>';

      ?> 

      
        

      
      </div>
<div class="course-display">

  <?php
  
    if(isset($_POST['search'])){
    
      $level = $_POST['Level'];
      $semester = $_POST['semester'];
       $sql = "SELECT * FROM questions_tb WHERE Question_level ='$level' AND Question_semester='$semester'";
            $sql_run = $con->query($sql);
if($sql_run->num_rows >  0){
            $output.='<table class="table table-striped">
  <tr>
  <th>Course Code</th>
  <th>Level</th>
  <th>Semester</th>
   <th>Action</th></tr>
  <tr>';
                 while ($row= $sql_run->fetch_assoc()) {
        $code= $row['Question_code'];
        $level= $row['Question_level'];
        $semester= $row['Question_semester'];
$output.=' <tr>
    <td>'.$code.'</td>
    <td>'.$level.'</td>
    <td>'.$semester.'</td>
    <td><a href="?question_id='.$code.'" style="color:red;"><i class="fa fa-trash "></i>Delete</a></td>
  </tr>';
        
    }
       $output.=' </table>';    

}

    }
    // 
  else{
     
     $sql = "SELECT * FROM questions_tb WHERE Question_level = 'LEVEL-100' AND Question_semester='FIRST'";
            $sql_run = $con->query($sql);
if($sql_run->num_rows >  0){
            $output.='<table class="table table-striped">
  <tr>
  <th>Course Code</th>
  <th>Level</th>
  <th>Semester</th>
  <th>Action</th></tr>';
                 while ($row= $sql_run->fetch_assoc()) {
        $code= $row['Question_code'];
        $level= $row['Question_level'];
        $semester= $row['Question_semester'];
    
        
$output.='<tr>
   <td>'.$code.'</td>
    <td>'.$level.'</td>
    <td>'.$semester.'</td>
   <td><a href="?question_id='.$code.'" style="color:red;"><i class="fa fa-trash "></i>Delete</a></td>
  </tr>';
        
    }
       $output.='</table>';    


 
          }


  }
// next for polytechinxc
 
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

 
 class="btn btn-primary"
       
    </nav>
</body>