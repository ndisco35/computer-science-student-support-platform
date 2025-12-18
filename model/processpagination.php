
<?php
    include "dbcon.php";

   $limit= 15;
$output='';
$page=0;
if(isset($_POST['page'])){
    $page= $_POST['page'];
}
else{
   $page=1; 
}
    //$page=1;
$output= "<center><h6><b>COMPUTER SCIENCE FINAL YEAR PROJECT TOPICS AND MATERIALS</b></h6></center><br>";
 $offset= ($page-1)*$limit;
 $sql= "SELECT * FROM project_tb ORDER BY id DESC LIMIT $offset,$limit";
 $sqlrun= ($con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $titles= $row['Project_title'];
         $id= htmlentities($row['Project_id']);
        $output.= "<a href='project_display.php?id=".$id." style='text-decoration:none'><div class='topic-content'>
          <p class='title'><i class='fa fa-bookmark frm-title' style='color:green; margin-right:10px;'></i>".$titles."</p></div></a>";
    }
 }
 else{
    $output.= "Record Not found";
 }


//pagination navigation bar
  $psql= "SELECT * FROM project_tb";
   $psqlrun= ($con->query($psql));
   $total_records= $psqlrun->num_rows;
   $total_pages= ceil($total_records/$limit);
   $output.='<center><table cellspacing="65" border="1"><tr class="page" >';
   if($page >1){
    $prev= $page-1;
    $output.= '<td class="page-item btn-danger" cellpadding="20" id="'.$prev.'"  style="margin-right:15px; cursor:pointer;padding:3px;"><< Prev</td>';
   }
    if($page < $total_pages){
     $page++;
      
    $output.= '<td class="page-item btn-success" id="'.$page.'" style="cursor:pointer;padding:3px;">Next >></td>';
   }
    $output.= '</tr><table></center>';
 echo $output;

        
    ?> 
