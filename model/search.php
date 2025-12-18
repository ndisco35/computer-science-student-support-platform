
<?php
    require BASE_PATH. "model/dbcon.php";
if(isset($_POST['searcText'])){
    $searchText= $_POST['searchText'];
$sql= "SELECT * FROM project_tb WHERE Project_title LIKE '%$searchText%'";
$sqlrun= ($con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $titles= htmlentities( $row['Project_title']);
          $id= htmlentities($row['Project_id']);
        $output.= "<a href='project_display.php?id='".$id."'' style='text-decoration:none'><div class='topic-content'>
          <p class='title'><i class='fa fa-bookmark frm-title' style='color:green'></i>".$titles."</p></div></a>";
    }
 }
 elseif($sqlrun->num_rows < 1) {
    $output.= "Record Not found";
 }
}

 else{
$output='';
$output= ' <p style="display: block;background-color: darkgreen;color:white;padding:5px 7px;width:200px;">LATEST ADDED TOPICS</p><br>';
    $sql= "SELECT * FROM project_tb ORDER BY id DESC LIMIT 3";
$sqlrun= ($con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $titles= htmlentities( $row['Project_title']);
         $id= htmlentities($row['Project_id']);
$output.= "<a href='project_display.php?id=".$id." style='text-decoration:none'><div class='topic-content'>
          <p class='title'><i class='fa fa-bookmark frm-title' style='color:green ; margin-right:10px;'></i>".$titles."</p></div></a>";
    }
 }
}

echo $output;

        
    ?> 
