<?php
     include "../model/cshelpaClass.php";
    // Initiatie class
    $cshelpa_Object = new cshelpaClass();
//session_start();
if(!(isset($_SESSION['Admin']))){
       header("Location: ../pages/error.html");
     }

    ?>
<!DOCTYPE html>

<html>

  <head>
   
 <meta charset="utf-8" />
  
  <title> Admin dashboard</title>
 <link rel="stylesheet" href="css/bootstrap.min.css">
 <link rel="stylesheet" href="../view/css/dashboard.css" type="text/css" />
 
 <link rel="stylesheet" href="../view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="../view/awesome font/css/font-awesome.min.css">
<script src="../view/jquery.js" type="text/javascript"></script>
   
 
 
 <script src="../view/jquery.js"></script>
 <style>
  li{font-size: 14px;}
</style>
 </head>

  
<body>
   
<!-- dashborad sidebar starts-->
 <div id="mySidenav" class="sidenav">
 
<div class="brand-logo"><img src="../view/images/logo.png" style="width:40%"></img></div>
 <center><p class="logo">ADMIN - PANEL</p>
</center>

      <a href="#" class="icon-a"
 ><i class="fa fa-dashboard icons"></i> &nbsp;&nbsp;Dashboard</a
>


      <a href="projectform.php" class="icon-a"
 ><i class="fa fa-plus icons"></i> &nbsp;&nbsp;Add Project</a
 >
   
   <a href="handout.php" class="icon-a"
 ><i class="fa fa-plus icons"></i> &nbsp;&nbsp;Add Handout</a
>
 

     <a href="question.php" class="icon-a"
        ><i class="fa fa-plus icons"></i> &nbsp;&nbsp;Add Question</a
>
  

    <p class="database-wrapper"
><i class="fa fa-database icons"></i> &nbsp;&nbsp;Database 
<i class="fa fa-caret-down" id="more"  style="font-size:13px;"></i> </p
>
<div id= "database-item"> 
<a href="#" class="icon-a"
 ><i class="fa fa-database icons"></i> &nbsp;&nbsp;Projects</a
>
 
<a href="courseAction.php" class="icon-a"
 ><i class="fa fa-database icons"></i> &nbsp;&nbsp;Handouts</a
>
 
<a href="questionAction.php" class="icon-a"
 ><i class="fa fa-database icons"></i> &nbsp;&nbsp;Past Questions</a
>
 
<a href="members.php" class="icon-a"
 ><i class="fa fa-database icons"></i> &nbsp;&nbsp;Members</a
>
 
<a href="#" class="icon-a"
 ><i class="fa fa-database icons"></i> &nbsp;&nbsp;Proposals</a
>
 
<a href="#" class="icon-a"
 ><i class="fa fa-database icons"></i> &nbsp;&nbsp;Softwares</a
>
 
<a href="search_topic.php" class="icon-a"
 ><i class="fa fa-search icons"></i> &nbsp;&nbsp;Search</a
>
</div>
    <a href="#" class="icon-a"
><i class="fa fa-envelope-open icons"></i> &nbsp;&nbsp;Contacts</a
>
 
     <a href="adminLogin.php" class="icon-a"
        ><i class="fa fa-sign-out icons"></i> &nbsp;&nbsp;Log-out</a >
 
<a href="../index.php" class="icon-a"
 ><i class="fa fa-globe icons"></i> &nbsp;&nbsp;Visit site</a
>
  

  </div>
 
<!-- dashborad sidebar ends-->

<!-- dashborad main body top starts-->
   <div id="main">
    
  <div class="head">
        
<div class="col-div-6">
<span
  style="font-size: 30px; font-weight:bold;cursor: pointer; color:#06a94d;"
            class="nav"
 >&#9776; Dashboard</span
>
 
<span
  style="font-size: 30px; cursor: pointer; color: white"
  class="nav2"
            >&#9776; Dashboard</span
 >
  </div>

  
      <div class="col-div-6">
 <div class="profile">
            <img src="../view/images/user.png" class="pro-img" />
            <p>JOHN NDIFON <span>CEO & Founder</span></p>
          </div>
        </div>
 
<!-- dashborad main body top ends-->

<!-- dashborad main body results starts-->
       <div class="clearfix"></div>
  </div>

 <div class="clearfix"></div>
 <br />

 <div class="col-div-3">
<div class="box">
          <p style="color:green"><?php
   
     $cshelpa_Object->projects();
    
    ?><br /><span style="color:green">Projects</span></p>
          <i class="fa fa-book box-icon" style="color:green"></i>
        </div>
      </div>
      <div class="col-div-3">
        <div class="box">
          <p style="color:#008080"><?php
   
     $cshelpa_Object->courses();
    
    ?><br /><span style="color:#008080">Hand-Outs</span></p>
         
 <i class="fa fa-bookmark  box-icon" style="color:color:#008080"></i>
        </div>
      </div>
      <div class="col-div-3">
        <div class="box">
          <p style="color:#483d8b"><?php
   
     $cshelpa_Object->questions();
    
    ?><br /><span style="color:#483d8b">Questions</span></p>
         
 <i class="fa fa-cubes box-icon" style="color:#483d8b"></i>
        </div>
      </div>
      <div class="col-div-3">
        <div class="box">
          <p style="color:#ffa500"><?php
   
     $cshelpa_Object->members();
    
    ?> <br /><span style="color:#ffa500">Members</span></p>
  
        <i class="fa fa-users box-icon" style="color:#ffa500"></i>
        </div>
      </div>
      <br />
      <div class="col-div-3">
        <div class="box">
          <p style="color:#483d8b"><?php
   
     $cshelpa_Object->analytic1();
    
    ?><br /><span style="color:#483d8b">Daily Visitors</span></p>
 
         <i class="fa fa-signal box-icon" style="color:#483d8b"></i>
        </div>
      </div>
      <div class="col-div-3">
        <div class="box">
          <p style="color:#ffa500"><?php
   
     $cshelpa_Object->analytic2();
    
    ?><br /><span style="color:#ffa500">Total Visitors</span></p>
 <i class="fa fa-group box-icon" style="color:#ffa500"></i>
  </div>
      </div>
      <div class="col-div-3">
        <div class="box">
          <p style="color:#1e90ff"><?php
   
     $cshelpa_Object->contact();
    
    ?><br /><span style="color:#1e90ff">Contacts</span></p>
 
<i class="fa fa-envelope-open box-icon" style="color:#1e90ff"></i>
        </div>
      </div>
      <div class="col-div-3">
        <div class="box" >
          <p style="color:#800000"><?php
   
     $cshelpa_Object->proposal();
    
    ?><br /><span style="color:#800000">Proposals</span></p>
  

<i class="fa fa-bolt box-icon" style="color:#800000"></i>
        </div>
      </div>
      <div class="col-div-3">
        <div class="box">
          <p style="color:#2f4f4e"><?php
   
     $cshelpa_Object->software();
    
    ?><br />
    <span style="color:#2f4f4e">Softwares</span></p>
  

 <i class="fa fa-tasks box-icon" style="color:#2f4f4e"></i>
        </div>
      </div>
      <div class="col-div-3">
        <div class="box">
          <p style="color:#2f4f4e"><?php
   
     $cshelpa_Object->downloads();
    
    ?><br /><span style="color:#2f4f4e">P_Downloads</span></p>
  

 <i class="fa fa-download box-icon" style="color:#2f4f4e"></i>
        </div>
      </div>
      <div class="clearfix"></div>
      <br /><br />
     
<!-- dashborad main body results ends-->

<!-- databse display section starts-->
<div class="database-section">
<div class="db-filter" style="color:black">Project Databse Records</div>
<div class="db-filter" style="color:black">

  <a href="projectform.php" class="btn btn-success"   style="margin-left:10px; height: 37px;font-size: 13px;">
    <i class="fa fa-plus" style="color:white"></i>Add New</a></form>
</div>

</div><br>
 <div class="col-div-8">
<div class="box-8">
<div class="content-box" id ="content-box">

<table class="table-striped">';
 <thead>  <tr>
      
<th>Project ID</th>

  <th>Title</th>
       <th>Level</th>       
<th>Download Link</th>
<th>Actions</th></tr> </thead><tbody>
<?php
    include "../model/dbcon.php";

 $counter =0;
if (isset($_GET['page_no']) && $_GET['page_no']!="") {
  $page_no = $_GET['page_no'];
  } else {
    $page_no = 1;
        }

  $total_records_per_page = 7;
    $offset = ($page_no-1) * $total_records_per_page;
  $previous_page = $page_no - 1;
  $next_page = $page_no + 1;
  $adjacents = "2"; 

   $psql= "SELECT * FROM project_tb";
   $psqlrun= ($con->query($psql));
  $total_records= $psqlrun->num_rows;
    $total_no_of_pages = ceil($total_records / $total_records_per_page);
  $second_last = $total_no_of_pages - 1; // total page minus 1

    $result = "SELECT * FROM `project_tb` LIMIT $offset, $total_records_per_page";
    $resultrun=($con->query($result));
    while($row = $resultrun->fetch_assoc()){
       $id= htmlentities($row['Project_id']);
        $titles= $row['Project_title'];
         $level= htmlentities($row['Level']);
         $link= htmlentities($row['Download_link']);
    
    echo '<tr>
    
        <td style="font-size:13px;">'.$id.'</td>
    <td style="font-size:13px;">'.$titles.'</td>
    <td style="font-size:13px;">'.$level.'</td>
     <td style="font-size:13px;">'.$link.'<button class="copyText btn btn-success" id="'.$link.'"><i class="fa fa-copy " style="margin-left:5px;">Copy</i></buton> </td>
    <td style="font-size:13px;"><a href="projec_edit.php?id='.$id.'">Action</a></td>
  </tr>';
        }

    ?>
</tbody>
</table>

<div style='padding: 10px 20px 0px; border-top: dotted 1px #CCC;'>
<strong>Page <?php echo $page_no." of ".$total_no_of_pages; ?></strong>
</div>

<ul class="pagination">
  <?php // if($page_no > 1){ echo "<li><a href='?page_no=1'>First Page</a></li>"; } ?>
    
  <li <?php if($page_no <= 1){ echo "class='disabled'"; } ?>>
  <a <?php if($page_no > 1){ echo "href='?page_no=$previous_page'"; } ?>>Previous</a>
  </li>
       
    <?php 
  if ($total_no_of_pages <= 10){     
    for ($counter = 1; $counter <= $total_no_of_pages; $counter++){
      if ($counter == $page_no) {
       echo "<li class='active'><a>$counter</a></li>";  
        }else{
           echo "<li><a href='?page_no=$counter'>$counter</a></li>";
        }
        }
  }
  elseif($total_no_of_pages > 10){
    
  if($page_no <= 4) {     
   for ($counter = 1; $counter < 8; $counter++){     
      if ($counter == $page_no) {
       echo "<li class='active'><a>$counter</a></li>";  
        }else{
           echo "<li><a href='?page_no=$counter'>$counter</a></li>";
        }
        }
    echo "<li><a>...</a></li>";
    echo "<li><a href='?page_no=$second_last'>$second_last</a></li>";
    echo "<li><a href='?page_no=$total_no_of_pages'>$total_no_of_pages</a></li>";
    }

   elseif($page_no > 4 && $page_no < $total_no_of_pages - 4) {     
    echo "<li><a href='?page_no=1'>1</a></li>";
    echo "<li><a href='?page_no=2'>2</a></li>";
        echo "<li><a>...</a></li>";
        for ($counter = $page_no - $adjacents; $counter <= $page_no + $adjacents; $counter++) {     
           if ($counter == $page_no) {
       echo "<li class='active'><a>$counter</a></li>";  
        }else{
           echo "<li><a href='?page_no=$counter'>$counter</a></li>";
        }                  
       }
       echo "<li><a>...</a></li>";
     echo "<li><a href='?page_no=$second_last'>$second_last</a></li>";
     echo "<li><a href='?page_no=$total_no_of_pages'>$total_no_of_pages</a></li>";      
            }
    
    else {
        echo "<li><a href='?page_no=1'>1</a></li>";
    echo "<li><a href='?page_no=2'>2</a></li>";
        echo "<li><a>...</a></li>";

        for ($counter = $total_no_of_pages - 6; $counter <= $total_no_of_pages; $counter++) {
          if ($counter == $page_no) {
       echo "<li class='active'><a>$counter</a></li>";  
        }else{
           echo "<li><a href='?page_no=$counter'>$counter</a></li>";
        }                   
                }
            }
  }
?>
    
  <li <?php if($page_no >= $total_no_of_pages){ echo "class='disabled'"; } ?>>
  <a <?php if($page_no < $total_no_of_pages) { echo "href='?page_no=$next_page'"; } ?>>Next</a>
  </li>
    <?php if($page_no < $total_no_of_pages){
    echo "<li><a href='?page_no=$total_no_of_pages'>Last &rsaquo;&rsaquo;</a></li>";
    } ?>
</ul>

    
          </div>
        </div>
      </div>

     
      <script src="../controller/requestpagination.js"></script>     
  <script src="../view/plugins/slide.js" type="text/javascript"></script>
 <script type="text/javascript">
  function CopyText(txt){
  const tempinput= document.createElement('input');
  tempinput.value= txt;
  document.body.appendChild(tempinput);
  tempinput.select();
  document.execCommand('copy');
  document.body.removeChild(tempinput);
  alert('Copied !');
}
 $(document).on("click",".copyText",function(){
        var txt= $(this).attr("id");
        CopyText(txt);
    });
</script>
  </body>
</html>