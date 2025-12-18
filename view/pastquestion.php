<?php
    include BASE_PATH."model/dbcon.php";
    session_start();
    $output='';
    $sql_run='';
    $contentType='';
     $sql='';
     /*
      if(!(isset($_SESSION['contenType']))){
        header("Location: ../pages/error.html");
     }
  */
    ?>

<!DOCTYPE html>

<html>
<title>cshelpa past questions</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />

 <base href="cshelpa">
 <link rel="stylesheet" href="view/css/pages.css" type="text/css" />
 <link rel="stylesheet" href="view/css/style.css" type="text/css" />
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
<style type="text/css">
</style>
</head>
<body>
  <!-- top menu starts -->
  <nav class="topmenu">
<div class="header-tap"><div>
        <a href="../index.php" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title" style="color:white"></i> &nbsp;&nbsp;Home</a></div>
 <div class="page-title">/ Past Questions</div>
</div></nav>
  <!-- top menu ends -->
    <!-- body section starts -->

    <div class="course-wrapper"><center>
      <h5>COMPUTER SCIENCE PAST QUESTIONS</h5></center>
      <div class="search-controls">
        <p><b>Use the advanced search field below to filter past questions</b></p>
       
<?php
$output.=' <form method="POST">';
$output.='<span>Level:</span><br>';
$output.='<select name="Level"> ';  
       $output.='<option>LEVEL100</option> 
          <option>LEVEL200</option>
        <option>LEVEL300</option>
      <option>LEVEL400</option>
      ';
      $output.='</select> <br><br>';
       $output.=' <input type="submit" class="btn btn-danger" name="search" value="Search"><br> ';
       $output.=' </form>';
$output.='<span style="color:red;">Hints:</span>Tap on dowmolad icon to download past questions';

      ?> 

      
        

      
      </div>
<div class="course-display">

  <?php
  
    if(isset($_POST['search'])){
    
      $level = $_POST['Level'];
       $sql = "SELECT * FROM questions_tb WHERE Question_level ='$level'";
            $sql_run = $con->query($sql);
if($sql_run->num_rows >  0){
            $output.='<table class="table table-striped">
  <tr>
  <th>COURSE TITLE</th>
  <th>LEVEL</th>
  <th>DOWNLOAD</th></tr>
  <tr>';
                 while ($row= $sql_run->fetch_assoc()) {
        $question= $row['Question'];
        $level= $row['Question_level'];
        
        $download= $row['Question_doc'];
$output.=' <tr>
    <td>'.$question.'</td>
    <td>'.$level.'</td>
    <td><a href="../model/'.$download.'" download><i class="fa fa-download "></i></a></td>
  </tr>';
        
    }
       $output.=' </table>';    

}

    }
    // 
  else{
     $sql = "SELECT * FROM questions_tb WHERE Question_level = 'LEVEL100'";
            $sql_run = $con->query($sql);
if($sql_run->num_rows >  0){
            $output.='<table class="table table-striped">
 <tr>
  <th>COURSE TITLE</th>
  <th>LEVEL</th>
  <th>DOWNLOAD</th></tr>
  <tr>';
                 while ($row= $sql_run->fetch_assoc()) {
        $question= $row['Question'];
        $level= $row['Question_level'];
        $download= $row['Question_doc'];
$output.=' <tr>
    <td>'.$question.'</td>
    <td>'.$level.'</td>
    <td><a href="../model/'.$download.'" download><i class="fa fa-download "></i></a></td>
  </tr>';
        
    }
        
    }
       $output.='</table>';    


 
          }


  
// next for polytechinxc
 
 


 echo $output;
    ?>
  
  

</div>

       </div>

<!-- footer start -->
<br><br>
<nav style="margin:0; text-align: center;width:100%;color:white;background-color:#023020;height: 230px;">
   <p><h1>CS~HELPA</h1><br>
    Meeting Your Academic Needs</p>
 
 
                <h6>Support Lines:</h6><br>
     <p>(+234)-8029249734  09080041485</p> <span>CopyRight © CSHELPA 2023</span>

 

       
    </nav>
     <!-- footer ends -->        
     

</body>