<?php
        require BASE_PATH."model/dbcon.php";
        if(isset($_GET['id'])){
            $id= $_GET['id'];
$sql= "SELECT * FROM project_tb WHERE Project_id ='$id'";
$sqlrun= ($con->query($sql));
 if($sqlrun->num_rows > 0){

    while ($row= $sqlrun->fetch_assoc()) {
        $titles= htmlentities( $row['Project_title']);
          $id= htmlentities($row['Project_id']);
          $download= htmlentities($row['Download_code']);
        $body= $row['Body'];
        $views= $row['Views'];
        $level= $row['Level'];
    }
session_start();
$_SESSION['download_pin']=$download;
$_SESSION['id']=$id;

 }

          }

        
      ?>
       <?php
       /*
  if($_SERVER['REQUEST_METHOD'] =="POST"){
            $name= $_POST['first-name'];
            echo "<script>
            alert('hello');</script>"; */
      ?>
    
<!DOCTYPE html>

<html>
<title>cshelpa payment</title>
  <head>
   <meta name= "viewport" content="width=device-width, initial-scale=1.0"/>
 <meta charset="utf-8" />
  <base href="/cshelpa/">
  
 <link rel="stylesheet" href="view/css/pages.css" type="text/css" />
 <link rel="stylesheet" href="view/css/forms.css" type="text/css" />
 <link rel="stylesheet" href="view/css/style.css" type="text/css" />
 <link rel="stylesheet" href="view/css/bootstrap.min.css" type="text/css" />
 <script type="text/javascript" src="jquery.js"></script>
<link rel="stylesheet" href="view/awesome font/css/font-awesome.min.css">
<script src="https://checkout.flutterwave.com/v3.js"></script>
<style type="text/css">
    .input-txt{
        height: 30px;
    }
    .modal-box{
        width: 100%;
        height: 100vh;
        background: black;
        position: fixed;
        z-index: 9;
        top:0;
        opacity: 0.7;
    }
    .payment-box{
        position: fixed;
        z-index: 999;
        top:45px;
    
    }
</style>
</head>
<body>

    <!-- page modal starts -->
<div class="modal-box " id="modal-box"></div>
<div class="payment-box form-wrapper" style="height: 450px;"  id="payment-box">
    <span style="color:red;font-weight:bold;float:right;margin-right: 30px;cursor: pointer;" onclick="closeModal();">X</span><br>
    <p>Please provide the information below before proceeding to payment</p>
    <form  method="POST" id="paymentForm">
<div class="form-group">
<label for="email">Email Address</label>
<input type="email" class="input-txt" id="email-address" name="email-address" required />
</div>
<div class="form-group">
<label for="first-name">First Name</label>
<input type="text" class="input-txt" id="first-name" name="first-name" required />
</div>
<div class="form-group">
<label for="last-name">Last Name</label>
<input type="text" class="input-txt" id="last-name" name="last-name" required/>
</div>
<div class="form-group">
<label for="first-name">Phone </label>
<input type="number" class="input-txt" id="contact" name="contact" required />
</div>

<div class="form-submith">
<input type = "button" name= "pay" id="pay"  value = "Submit" class="btn btn-success" style="width:100px;">
</div>
</form>



</div>
 <!-- flutter wave  starts -->
<div class="payment-box form-wrapper" style="height: 200px;"  id="flutter-box">
    <span style="color:red;font-weight:bold;float:right;margin-right: 30px;cursor: pointer;" onclick="closeModal2();">X</span><br>
   
<center>
    <p style="color:green">Proceed to payment!</p>
<input type = "button" name= "pay" id="payBtn"  value = "Pay With Flutter Wave" class="btn btn-danger" style="width:170px;" ></center>
</div>
<!-- flutter wave  stops -->

  <!-- top menu starts -->

  <nav class="topmenu">
<div class="header-tap"><div>
        <a href="../index.php" class="icon-a frm-title" 
 ><i class="fa fa-arrow-left frm-title" style="color:white"></i> &nbsp;&nbsp;Home</a></div>
 <div class="page-title">/ Assignment Support</div>
</div></nav>
  <!-- top menu ends -->
    <!-- body section starts -->

    <div class="course-wrapper">
    
<p>To download the complete material for this project topic,<br>
You need to make the payment below.  </p>
<b>Price:</b><span>Two-Thousand Naira Only(<b>#2,000</b>)</span><br><br>
 <i style="color:green;">When your payment is successful, you will be redirected to a dowload page</i>
 <center> <button  class="btn btn-success" onclick="openModal();" style="width:200px;"><i class="fa fa-credit-card " style="margin-right:10px"></i>Pay Now</button>  </center><br><br>
 <h5>Alternative payment method</h5>
 <table>
   <tr>
     <td>ACCOUNT NUMBER:</td>     <td><b>3182097570</b></td>
   </tr>
    <tr>
     <td>ACCOUNT NAME:</td>     <td><b>JOHN, NDIFON ERIM</b></td>
   </tr>
    <tr>
     <td>BANK:</td>     <td><b>FIRST BANK</b></td>
   </tr>
 </table>
 <b>Please send evidence of payment and the project_ID of the project you are paying for to this whatsApp number
  (<span style="color:green;">+2348029249734</span>)</b><br><br>
  <p>Our support team will give you the download link 10 mimiutes after your payment is confirmed.</p>
       </div>

<!-- footer start -->

     <!-- footer ends -->        
     
<br><br>
<nav style="margin-top:280px; text-align: center;width:100%;color:white;background-color:#023020;height: 230px;">
   <p><h1>CS~HELPA</h1><br>
    Meeting Your Academic Needs</p><br>


 
 
                <h6>Support Lines:</h6><br>
     <p>(+234)-8029249734  09080041485</p> <span>CopyRight © CSHELPA 2023</span>

 
 
       
    </nav>
    // navigation script
<script type="text/javascript">
     $('#modal-box').hide();
    $('#payment-box').hide();
  $('#flutter-box').hide();
    function closeModal(){
        $('#modal-box').hide();
        $('#payment-box').hide();
    }
function openModal(){
        $('#modal-box').show();
        $('#payment-box').fadeIn("slow");
    }
function closeModal2(){
        $('#modal-box').hide();
        $('#payment-box').hide();
         $('#flutter-box').hide();
    }

</script>
<script type="text/javascript">
  $('#pay').on('click', function(e){
        e.preventDefault();   
  $('#modal-box').show();}
</script>
    
    <script>
        // paystack
        
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('payBtn').addEventListener('click', function () {
        const fname = document.getElementById('first-name').value;
const lname = document.getElementById('last-name').value;
const email = document.getElementById('email-address').value;
const fullname= fname + ' ' + fname; 
const contact = document.getElementById('contact').value;
        FlutterwaveCheckout({
                public_key: "FLWPUBK_TEST-cd1a23a58029af7a2917e9d7313d99e6-X",
      tx_ref: 'CSH'+Math.floor((Math.random() * 1000000000) + 1),
            amount: 5000,
            currency: "NGN",
            payment_options: "card, banktransfer, ussd",
            redirect_url: "http://localhost/cshelpa/view/verify_payment.php",
            customer: {
               email: email,
        phone_number: contact,
        name: fullname,
            },
             customizations: {
        title: "Project Payment",
        description: "Payment for project material at cshelpa",
        logo: "http://localhost/cshelpa/view/images/logo.png",
      },
            callback: function (data) {
                console.log(data);
                alert('Payment completed. Transaction ID: ' + data.transaction_id);
            },
            onclose: function() {
                console.log('Payment closed');
            }
        });
    });
});
</script>
      <script src="/cshelpa/controller/AjaxRequest.js"></script>
</body>