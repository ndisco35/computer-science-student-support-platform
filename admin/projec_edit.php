
<?php
     include "../model/cshelpaClass.php";
      include "../model/dbcon.php";
    // Initiatie class
    $cshelpa_Object = new cshelpaClass();
    $id = $_GET['id'];
    $sql= "SELECT * FROM project_tb WHERE Project_id ='$id'";
$sqlrun= ($con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $titles= htmlentities( $row['Project_title']);
         // $id= htmlentities($row['Project_id']);
        $body= $row['Body'];
        $doc= $row['Document'];
        $level= $row['Level'];
    }
 }
if(isset($_POST['update'])){
   $id = $_GET['id'];
$cshelpa_Object->Update_project($id);
}

if(isset($_POST['delete'])){
   $id = $_GET['id'];
$cshelpa_Object->Delete_project($id);
}
    ?>
    


<!DOCTYPE html>

<html>
<title>cshelpa project uploading form</title>
  <head>
   
 <meta charset="utf-8" />
 
 <link rel="stylesheet" href="../view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="../view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="../view/awesome font/css/font-awesome.min.css">
 <script src="../view/jquery.js"></script>
 <style type="text/css">
body{
   background-image:url('../view/images/form.jpg');
   background-size:cover;

background-position: center;

background-attachement:fixed;

background-repeat:no-repeat;

}
label{color:black;}
 </style>
 </head>
 <body>

</div>
<div class="form-container" style="height: 920px; background: white;" >

<div class="form-header"><div>
      <a href="admin_dashboard.php" class="icon-a"
 ><i class="fa fa-dashboard "></i> &nbsp;&nbsp;Dashboard</a></div>
 <div><h5 style="color:darkgreen;">/Projection Uploading Form</h5></div>
</div><br>
<!-- input controls start -->
<div class="form-controls">
   <form id="projectForm" method="POST">
<label class="input-label">
   Project Title
</label><br>
<input type="text" name="P_title" id="P_title"  class="txt"   value="<?php echo $titles;?>" required/></div><br>
<div class="form-controls">
<label class="input-label">
   Project Level
</label><br>
<select name="P_level" id="P_level" class="txt"  required/>
<option><?php echo $level;?></option>
<option>HND/BSC</option>
<option>ND</option></select>
</div><br>

<div class="form-controls">
<label class="input-label">
   Body
</label><br>
<textarea name="P_body" id ="P_body" cols="100" rows="20"/><?php echo $body;?></textarea>
</div><br>
 

<button name="update" class="btn btn-primary"  id="project-btn" style="width:200px;">Update</button>
<button name="delete" class="btn btn-danger"  id="project-btn" style="width:200px;">Delete</button>
</div>
<!-- input controls ends -->
</form>

 </body>
 </html>
