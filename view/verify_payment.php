<?php
session_start();
include BASE_PATH.'model/dbcon.php';

if(isset($_GET['transaction_id'])){
  $transac_id= $_GET['transaction_id'];
  $ref= $_GET['tx_ref'];
  $status= $_GET['status'];

}


$email= $_SESSION['customer-email'];
$number= $_SESSION['customer-number'];
  $sql_verify = "SELECT * FROM initiate_payment WHERE Client_no ='$number'";
            $sql_runs = $con->query($sql_verify);
             if($sql_runs->num_rows >  0){
                //session_start();
                 while ($row= $sql_runs->fetch_assoc()) {
        $fname= $row['First_name'];
        $lname= $row['Last_name'];
        
    } }
    $fullname = $fname. " ".$lname;

$Date_time = date('m/d/y h:i:s a',time());

$download_pin = $_SESSION['download_pin'];
           $id= $_SESSION['id'];
           $item= $id;

           if($status==='successful'){

$sql = "INSERT INTO payment_tb(Client_name,Client_email,Client_no,Item_purchased,Reference_code,Transac_id,Transac_status,Transac_date)
                        VALUES(?, ?,?,?,?,?,?,?)";
                $stmt = $con->prepare($sql);
                $stmt->bind_param("ssssssss",$fullname,$email,$number,$item,$ref,$transac_id,$status,$Date_time);
                $stmt->execute();

                 if(!$con->error){
                   header("Location:".BASE_URL." view/download?download_pin=".$download_pin."");
                    
                    }
                    else{
                        echo $con->error;
                    }


           }else{
            header("Location:".BASE_URL."pages/payerror");
           }

?>
