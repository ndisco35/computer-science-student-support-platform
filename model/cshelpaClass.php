<?php
   session_start();
// error_reporting(0);
// Import PHPMailer classes into the global namespace 
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\SMTP; 
use PHPMailer\PHPMailer\Exception; 
$_SESSION['response']=" ";

class cshelpaClass{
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

//memebers registration method
     public function member_registration($post){
     
        $date = date("Y-m-d");
        // auto generate access code
        $randomnumber= mt_rand(100000,999999);
    $digits= str_split($randomnumber);
   shuffle($digits);
    $shuffle= implode('', $digits);
 
        
        if(!empty($post)){
            $fullname = $this->con->real_escape_string($_POST['fullname']);
            $email = $this->con->real_escape_string($_POST['email']);
            $Institution = $this->con->real_escape_string($_POST['Institution']);
            $InstitutionType = $this->con->real_escape_string($_POST['InstitutionType']);
            $encryEmail= md5($email);

            //checking if email exit before registration
            $sql = "SELECT * FROM members_tb WHERE Email ='$email'";
            $sql_run = $this->con->query($sql);
            if($sql_run->num_rows > 0){
                echo "emailexist";
            }
             if($sql_run->num_rows < 1){
                
            
            //inserting to database
            $sql = "INSERT INTO members_tb(Full_name, Email, Institution, Institution_type, Reg_date, Access_pin)
                        VALUES(?, ?, ?, ?, ?, ?)";
                $stmt = $this->con->prepare($sql);
                $stmt->bind_param("ssssss", $fullname,  $email, $Institution, $InstitutionType, $date, $shuffle);
                $stmt->execute();
                if(!$this->con->error){
                    echo "successful";
                    $_SESSION['accessCode'] = $shuffle;

                    //SENDING ACCESS CODE TO NEW MEMBER EMAIL
                   /*

require BASE_PATH.'PHPMailer\Exception.php'; 
require BASE_PATH.'PHPMailer\PHPMailer.php'; 
require BASE_PATH.'PHPMailer\SMTP.php'; 

// Create an instance; Pass `true` to enable exceptions 
$mail = new PHPMailer; 

// Server settings 
//$mail->SMTPDebug = SMTP::DEBUG_SERVER;    //Enable verbose debug output 
$mail->isSMTP();                            // Set mailer to use SMTP 
$mail->Host = 'smtp.gmail.com';           // Specify main and backup SMTP servers 
$mail->SMTPAuth = true;                     // Enable SMTP authentication 
$mail->Username = 'ndifonjohn2021@gmail.com';       // SMTP username 
$mail->Password = 'dbigogcuqocetmqx';         // SMTP password 
$mail->SMTPSecure = 'ssl';                  // Enable TLS encryption, `ssl` also accepted 
$mail->Port = 465;                          // TCP port to connect to 

// Sender info 
$mail->setFrom('ndifonjohn2021@gmail.com', 'CS~HELPA'); 
$mail->addReplyTo('ndifonjohn2021@gmail.com', 'CS~HELPA'); 

// Add a recipient 
$mail->addAddress($email); 

//$mail->addCC('cc@example.com'); 
//$mail->addBCC('bcc@example.com'); 

// Set email format to HTML 
$mail->isHTML(true); 

// Mail subject 
$mail->Subject = 'CS~HELPA membership Access Code'; 

// Mail body content 
$bodyContent = "<div style='heigh:60px;width:100%;padding:5px;color:white;text-align:center;background:#023020'><h1>CS-HELPA</h1><br><p>Providing Academic Resources</p></div>"; 
$bodyContent .= '<p>Welcome to CS~HELPA your registration was successful</p>';
$bodyContent .= '</h1>'.$shuffle.'</h1>'; 
$bodyContent .= '<p>The Above code is your Unique Access Pin which you can use to access course materials and Past question on cshelpa</b></p>'; 
$mail->Body    = $bodyContent; 

// Send email 
if(!$mail->send()) { 
    $message=  'Mailfail'; 
} else { 
    $message= 'Message has been sent';
}


                   */

        
                }
           
                else{
                    echo "error";
                }
                 }
            }
        }
          
// method of project registration
public function add_Project($post){
// generating dowload link unique code
    $random= mt_rand(100,999);
 $alphabet= range('a','z');
 shuffle($alphabet);
 $alphatrim = substr(implode('',$alphabet),0,6);
$unique = $alphatrim.$random;
if(!empty($post)){
            $p_title = $this->con->real_escape_string($_POST['P_title']);
            $p_level = $this->con->real_escape_string($_POST['P_level']);
            $p_body = $this->con->real_escape_string($_POST['P_body']);
             $p_date = date("Y-m-d");
             $p_id= mt_rand(1000,9999);
             $p_pin= $unique;
             $download_link = 'view/download.php?download_pin='."$p_pin";
             $views=0;
                $Domain='cshelpa.com/';

             //uploading project material
                $targetDir = "DOC/projects/";
$targetFile = $targetDir.basename($_FILES["P_doc"]["name"]);
$Filename = $_FILES['P_doc']["name"];
$allowed_extention= array('doc','docx','pdf');
         $file_extention=pathinfo($Filename,PATHINFO_EXTENSION);
         if(in_array($file_extention, $allowed_extention)){
  //move_uploaded_file($_FILES["P_doc"]["tmp_name"], $targetFile);
$psql = "INSERT INTO project_tb(Project_id, Project_title,Body, Level, Download_code, Download_link, Document, Views,Reg_date,Domain)
                        VALUES(?, ?, ?, ?, ?, ?,?,?,?,?)";
                $stmt = $this->con->prepare($psql);
                $stmt->bind_param("ssssssssss", $p_id, $p_title,$p_body, $p_level, $p_pin, $download_link, $targetFile,$views,$p_date,$Domain);
                $stmt->execute();

                 if(!$this->con->error){
                    echo " Project successfully Added";
                    move_uploaded_file($_FILES["P_doc"]["tmp_name"], $targetFile);
                    }
                    else{
                        echo "Error occured adding prject: ".$this->con->error;
                    }
 //echo "file upload succesful";
 
            }
            else {
                echo "Invalid file type";
            }

}

}


//INSERTING COURSE MATERIALS
public function add_Course($post){
if(!empty($post)){
            $c_title = $this->con->real_escape_string($_POST['cTitle']);
            $c_code = $this->con->real_escape_string($_POST['cCode']);
            $c_level = $this->con->real_escape_string($_POST['cLevel']);
             $c_semester = $this->con->real_escape_string($_POST['cSemester']);
             $c_date = date("Y-m-d");
             

             //uploading project material
                $ctargetDir = "DOC/courses/";
$ctargetFile = $ctargetDir.basename($_FILES["cDoc"]["name"]);
$cFilename = $_FILES['cDoc']["name"];
$allowed_extention= array('doc','docx','pdf');
         $file_extention=pathinfo($cFilename,PATHINFO_EXTENSION);
         if(in_array($file_extention, $allowed_extention)){
  //move_uploaded_file($_FILES["cDoc"]["tmp_name"], $targetFile);
$csql = "INSERT INTO course_tb(Course_title,Course_code,Course_level, Course_document,Course_date,Course_semester)
                        VALUES(?, ?, ?, ?, ?, ?)";
                $stmt = $this->con->prepare($csql);
                $stmt->bind_param("ssssss", $c_title, $c_code,$c_level, $ctargetFile, $c_date, $c_semester);
                $stmt->execute();

                 if(!$this->con->error){
                    echo " Course successfully Added";
                    move_uploaded_file($_FILES["cDoc"]["tmp_name"], $ctargetFile);
                    }
                    else{
                        echo "Error occured adding prject";
                    }
 
            }
            else {
                echo "Invalid file type";
            }

}

}

//INSERTING PAST QUESTIONS
public function add_Question($post){
if(!empty($post)){
            $q_title = $this->con->real_escape_string($_POST['qTitle']);
            $q_level = $this->con->real_escape_string($_POST['qLevel']);
             $q_date = date("Y-m-d");
             

             //uploading project material
                $qtargetDir = "DOC/Pquestions/";
$qtargetFile = $qtargetDir.basename($_FILES["qDoc"]["name"]);
$qFilename = $_FILES['qDoc']["name"];
$allowed_extention= array('doc','docx','pdf');
         $file_extention=pathinfo($qFilename,PATHINFO_EXTENSION);
         if(in_array($file_extention, $allowed_extention)){
  //move_uploaded_file($_FILES["cDoc"]["tmp_name"], $targetFile);
$qsql = "INSERT INTO question_tb(Question,Question_level,Question_date,Question_doc)
                        VALUES(?, ?, ?, ?)";
                $stmt = $this->con->prepare($qsql);
                $stmt->bind_param("ssss", $q_title, $q_level,$q_date, $qtargetFile);
                $stmt->execute();

                 if(!$this->con->error){
                    echo " Past Question successfully Added";
                    move_uploaded_file($_FILES["qDoc"]["tmp_name"], $qtargetFile);
                    }
                    else{
                        echo "Error occured adding prject";
                    }
 
            }
            else {
                echo "Invalid file type";
            }

}

}


//SUBMITTING SOFTWARE PROPOSAL
public function add_Proposal($post){
if(!empty($post)){
            $pro_name = $this->con->real_escape_string($_POST['Fullname']);
            $pro_email = $this->con->real_escape_string($_POST['email']);
            $pro_ownerType = $this->con->real_escape_string($_POST['ownerType']);
             $pro_productType = $this->con->real_escape_string($_POST['productType']);
             $pro_productpurpose = $this->con->real_escape_string($_POST['productpurpose']);
             $pro_comment = $this->con->real_escape_string($_POST['comment']);
             $pro_date = date("Y-m-d");

             $prosql = "INSERT INTO proposal_tb(Client_name,Client_email,Ownership,property_type,Contact_date,Comment)
                        VALUES(?, ?, ?, ?, ?, ?)";
                $stmt = $this->con->prepare($prosql);
                $stmt->bind_param("ssssss", $pro_name, $pro_email,$pro_ownerType,$pro_productType,$pro_date, $pro_comment);
                $stmt->execute();

                 if(!$this->con->error){
                    echo "successful";
                    
                    }
                    else{
                        echo "Error occured submiting proposal";
                    }
         }
     }

     //SUBMITTING CONTACT FORM
public function add_Contact($post){
if(!empty($post)){
            $con_name = $this->con->real_escape_string($_POST['fullname']);
            $con_email = $this->con->real_escape_string($_POST['email']);
            $con_msgbody = $this->con->real_escape_string($_POST['msgbody']);
           
             $con_date = date("Y-m-d");

             $consql = "INSERT INTO contact_tb(C_name,C_email,Body,C_Date)
                        VALUES(?, ?, ?, ?)";
                $stmt = $this->con->prepare($consql);
                $stmt->bind_param("ssss", $con_name, $con_email,$con_msgbody,$con_date);
                $stmt->execute();

                 if(!$this->con->error){
                    echo "successful";
                    
                    }
                    else{
                        echo "Error occured submiting proposal";
                    }
         }
     }
     // : : FORM SUBMISSION METHODS STOPS HERE :: //

      // USER LOGIN METHOD
public function Login($post){
if(!empty($post)){
            $accessPin = $this->con->real_escape_string($_POST['accessPin']);

               $sql = "SELECT * FROM members_tb WHERE Access_pin ='$accessPin'";
            $sql_run = $this->con->query($sql);
            if($sql_run->num_rows < 1){
                $_SESSION['response']="Incorrect Access Pin ,Please provide a valid pin! ";
            }
             if($sql_run->num_rows >  0){
                //session_start();
                 while ($row= $sql_run->fetch_assoc()) {
        $Institution= $row['Institution_type'];
        $_SESSION['contenType']= $Institution;
        
    }
            
           
            header("Location:".BASE_URL."view/courehandout");
                    }
         }
     }



       //TRACKING PROJECT DOWNLOADS
public function add_downloads($post){
if(!empty($post)){
            $projectId = $this->con->real_escape_string($_POST['projectId']);
             $stats =1;
             
           // checking if topic has been dowloaded before then updte no. of downloads
            $select= "SELECT * FROM downloads WHERE Project_id ='$projectId'";
             $select_run = $this->con->query($select);
             if($select_run->num_rows > 0){
                $update= "UPDATE `downloads` SET DOWNLOADz= DOWNLOADz + 1 WHERE Project_id ='$projectId'";
$Updaterun= ($this->con->query($update));
             } else{
                
             $consql = "INSERT INTO downloads(Project_id,DOWNLOADz)
                        VALUES(?, ?)";
                $stmt = $this->con->prepare($consql);
                $stmt->bind_param("ss",$projectId,$stats);
                $stmt->execute();

                 if(!$this->con->error){
                    echo "successful";
                    
                    }
                    else{
                        echo "Error";
                    }
                }
            
         }
     }

       // : : ALL DATABASE SELECT METHODS STARTS HERE :: //

     // selecting members method
     public function Members(){
               $sql = "SELECT * FROM members_tb";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }
//selecting project s
      public function projects(){
               $sql = "SELECT * FROM project_tb";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }
//selecting project courses
      public function courses(){
               $sql = "SELECT * FROM course_tb";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }
     //selecting project questions
      public function questions(){
               $sql = "SELECT * FROM questions_tb";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }

     //selecting daily visitor
      public function analytic1(){
        $date= date("Y-m-d");
               $sql = "SELECT * FROM visitors_tb WHERE Date_visit =$date";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }

     //selecting daily unique visitor
      public function analytic2(){
        
               $sql = "SELECT * FROM visitors_tb";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }
     //selecting contacts
      public function contact(){
               $sql = "SELECT * FROM contact_tb";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }
 //selecting proposals
      public function proposal(){
               $sql = "SELECT * FROM proposal_tb";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }

    //selecting softwares
      public function software(){
               $sql = "SELECT * FROM sotware_tb";
            $sql_run = $this->con->query($sql);
            $Report=$sql_run->num_rows;
                echo $Report;
             
     }

// selectin dowloads
     public function downloads(){
               $sql = "SELECT SUM(DOWNLOADz) As totals FROM downloads";
            $sql_run = $this->con->query($sql);
            $Result=$sql_run->fetch_assoc();
            $Report= $Result['totals'];
                echo $Report;
             
     }

      // : : ALL DATABASE UPDATE METHODS STARTS HERE :: //
      public function Update_project($id){
 $p_title = $this->con->real_escape_string($_POST['P_title']);
            $p_level = $this->con->real_escape_string($_POST['P_level']);
            $p_body = $this->con->real_escape_string($_POST['P_body']);

    $sql = "UPDATE `project_tb` SET Project_title= '$p_title',Level= '$p_level',Body= '$p_body' WHERE Project_id ='$id'";
            $sql_run = $this->con->query($sql);
             if(!$this->con->error){
                echo "<script>alert('Record Updated')</script>";
             }
             
     }

     // DELETE METHOD FOR PROJECT
     public function Delete_project($id){
         $sql = "DELETE  FROM `project_tb`  WHERE Project_id ='$id'";
            $sql_run = $this->con->query($sql);
             if(!$this->con->error){
                echo "<script>alert('Record deleted !')</script>";
             }
             
     }

      // ADMIN LOGIN METHOD
public function adminLogin($post){
if(!empty($post)){
            $username = $this->con->real_escape_string($_POST['username']);
            $password = $this->con->real_escape_string($_POST['password']);

               $sql = "SELECT * FROM admin_tb WHERE username ='$username' AND password ='$password'";
            $sql_run = $this->con->query($sql);
            if($sql_run->num_rows < 1){
                echo "<script>alert('Invalid login !')</script>";
            }
             if($sql_run->num_rows >  0){
                session_start();
        $_SESSION['Admin']= $username;
        
      header("Location:".BASE_URL."admin/admin_dashboard");
            
           
                        
                    }
         }
     }

   //Initiating payment FORM
public function add_customer($post){
if(!empty($post)){
            $fname = $this->con->real_escape_string($_POST['first-name']);
            $lname = $this->con->real_escape_string($_POST['last-name']);
            $email = $this->con->real_escape_string($_POST['email-address']);
            $contact = $this->con->real_escape_string($_POST['contact']);
           $fullname= $fname. ' '.$lname;
             $pay_date = date("Y-m-d");

             $sql = "INSERT INTO initiate_payment(First_name,Last_name,Email,Client_no,pay_date)
                        VALUES(?, ?, ?, ?,?)";
                $stmt = $this->con->prepare($sql);
                $stmt->bind_param("sssss", $fname, $lname,$email,$contact,$pay_date);
                $stmt->execute();

                 if(!$this->con->error){
                     $_SESSION['customer-fname']= $fname;
                
                     $_SESSION['customer-email']= $email;
                      $_SESSION['customer-number']=$contact;
                    echo "successful";
                
                   // $Customers= array($fname,$lname,$email);
                
                    }
                    else{
                        echo "Error occured submitting deatails";
                    }
         }
     }
//last class curler
            }
        