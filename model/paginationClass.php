<?php
class paginationClass{
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "cshelpadb";
    public $con;
    // public $form_no;

    // Set connection with server
    public function __construct(){
        $this->con = new mysqli($this->servername, $this->username, $this->password, $this->dbname);
        if($this->con->connect_error){
            die($this->con->connect_error);
        }
    }
// pagination method for project
 public function Project_pagination(){
    $output="";
 $sql= "SELECT * FROM project_tb ORDER BY Views LIMIT 5";
 $sqlrun= ($this->con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $titles= $row['Project_title'];
         $id= $row['Project_id'];
        $output.= "<a href='project_display.php?id=".$id." style='text-decoration:none'><div class='topic-content'>
          <p class='title'><i class='fa fa-bookmark frm-title' style='color:green; margin-right:10px;'></i>".$titles."</p></div></a>";
    }
 }
 else{
    $output.= "Record Not found";
 }

 echo $output;
}

}
?>



