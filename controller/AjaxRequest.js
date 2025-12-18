   $("#loader").hide();
   $("#message").hide();

   // preloading function 
   function ResponseTimer(){
$("#reg-btn").prop("disabled",true);
$("#loader").show();
var timer= setInterval(timerController,100);
var c = 0;
//creating timer function
function timerController(){
   //$('#dis').html()= c;
c=++c;
if(c==30){
 $("#reg-btn").prop("disabled",false);
  $("#message").show();
    $("#reg-form").fadeOut("slow");
clearInterval(timer);
$("#loader").hide();
}
}
  }

// member registration request
    $('#reg-btn').on('click', function(e){
        e.preventDefault();
        var frmData =  new FormData($('#registrationForm')[0]);
            // alert(phone_num);
            $.ajax({
                type: "POST",
                cache: "false",
                async: "false",
                url: "model/classProcess.php",
                processData: false,
                contentType: false,
                
                data: frmData,
                success: function(edit_data){
                    console.log(edit_data);
                    if(edit_data == "successful"){
                      ResponseTimer();
                      getsession();
                        
                    }
                    if(edit_data == "emailexist"){
                       alert('Sorry this Email is already Registered with US');
                     
                        
                    }
                     
                },
                error: function(edit_data){
                    console.log("Oops...", "Operation failed.", "error");
                }
            });
        });


    // getting session code
    function getsession() {
        var frmData =  new FormData($('#registrationForm')[0]);
            // alert(phone_num);
            $.ajax({
                type: "GET",
                cache: "false",
                async: "false",
                url: "pages/response.php",
                processData: false,
                contentType: false,
                
                data: frmData,
                success: function(edit_data){
                    console.log(edit_data);
                  document.getElementById("CODE").innerHTML= edit_data; 
                },
                error: function(edit_data){
                    console.log("Oops...", "Operation failed.", "error");
                }
            });
    }
    //getsession();

    //ADD NEW PRJECT 
     $('#project-btn').on('click', function(e){
        e.preventDefault();
        var frmData =  new FormData($('#projectForm')[0]);
            // alert(phone_num);
            $.ajax({
                type: "POST",
                cache: "false",
                async: "false",
                url: "model/classProcess.php",
                processData: false,
                contentType: false,
                 mimeType: "multipart/form-data",
                data: frmData,
                success: function(edit_data){
                    console.log(edit_data);
                    alert(edit_data);
                document.getElementById('P_body').value="";
document.getElementById('P_title').value="";


                     
                },
                error: function(edit_data){
                    console.log("Oops...", "Operation failed.", "error");
                }
            });
        });

 //ADD NEW COURSE 
     $('#course-btn').on('click', function(e){
        e.preventDefault();
        var frmData =  new FormData($('#courseForm')[0]);
            // alert(phone_num);
            $.ajax({
                type: "POST",
                cache: "false",
                async: "false",
                url: "model/classProcess.php",
                processData: false,
                contentType: false,
                 mimeType: "multipart/form-data",
                data: frmData,
                success: function(edit_data){
                    console.log(edit_data);
                    alert(edit_data);
                 $("#cTitle").val()= "";
                  $("#cCode").val()= "";
                   $("#cLevel").val()= "";
                    $("#cSemester").val()= "";
                     $("#cDoc").val()="";
                     
                },
                error: function(edit_data){
                    console.log("Oops...", "Operation failed.", "error");
                }
            });
        });

 //ADD PAST QUESTION 
     $('#q-btn').on('click', function(e){
        e.preventDefault();
        var frmData =  new FormData($('#questionForm')[0]);
            // alert(phone_num);
            $.ajax({
                type: "POST",
                cache: "false",
                async: "false",
                url: "model/classProcess.php",
                processData: false,
                contentType: false,
                 mimeType: "multipart/form-data",
                data: frmData,
                success: function(edit_data){
                    console.log(edit_data);
                    alert(edit_data);
                 $("#cTitle").val()= "";
                  $("#cCode").val()= "";
                   $("#cLevel").val()= "";
                    $("#cSemester").val()= "";
                     $("#cDoc").val()="";
                     
                },
                error: function(edit_data){
                    console.log("Oops...", "Operation failed.", "error");
                }
            });
        });

// Submitting proposal with fetch api
 $('#proposal-btn').on('click', function(e){
        e.preventDefault();
// Get form inputs
const Fullname = document.getElementById('Fullname').value;
const email = document.getElementById('email').value;
const ownerType = document.getElementById('ownerType').value;
const productType = document.getElementById('productType').value;
const productpurpose = document.getElementById('productpurpose').value;
const comment = document.getElementById('comment').value;
const txt = document.getElementById('txt');
// Create a FormData object
const formData = new FormData();
formData.append('Fullname', Fullname);
formData.append('email', email);
formData.append('ownerType', ownerType);
formData.append('productType', productType);
formData.append('productpurpose', productpurpose);
formData.append('comment', comment);

// Send the form data using Fetch API
fetch('model/classProcess.php', {
  method: 'POST',
  body: formData
})
.then(response => response.text())
.then(data => {
    txt.value= data;
  if (txt.value === 'successful') {
    $("#alertMsg").show();
document.getElementById('Fullname').value="";
document.getElementById('email').value="";
document.getElementById('ownerType').value="";
document.getElementById('productType').value="";
document.getElementById('productpurpose').value="";
 document.getElementById('comment').value="";
 window.moveTo(10,10);
  } else {
    console.log(data);
  }
})
.catch(error => {
  console.error('Error:', error);
});

});

// Submitting contact form
 $('#contact-btn').on('click', function(e){
        e.preventDefault();
// Get form inputs
const fullname = document.getElementById('fullname').value;
const email = document.getElementById('email').value;
const msgboy = document.getElementById('msgbody').value;
const txt = document.getElementById('txt');
// Create a FormData object
const formData = new FormData();
formData.append('fullname', fullname);
formData.append('email', email);
formData.append('msgbody', msgboy);

// Send the form data using Fetch API
fetch('model/classProcess.php', {
  method: 'POST',
  body: formData
})
.then(response => response.text())
.then(data => {
    txt.value= data;
  if (txt.value === 'successful') {
    $("#alertMsg").fadeIn("slow");
document.getElementById('fullname').value="";
document.getElementById('email').value="";
document.getElementById('msgbody').value="";
document.getElementById('txt').value="";

 window.moveTo(10,10);
  } else {
    console.log(data);
  }
})
.catch(error => {
  console.error('Error:', error);
});

});


// member login
    $('#login-btn').on('click', function(e){
        e.preventDefault();
        var frmData =  new FormData($('#MemberlogForm')[0]);
            // alert(phone_num);
            $.ajax({
                type: "POST",
                cache: "false",
                async: "false",
                url: "model/classProcess.php",
                processData: false,
                contentType: false,
                
                data: frmData,
                success: function(edit_data){
                    console.log(edit_data);
                    if(edit_data == "signin"){
                          $("#error").fadeIn("slow");
                    alert('Sorry this Email is already Registered with US');
             //$("#message").show();
             //$("#reg-form").hide();

                    
                        
                    }
                    if(edit_data == "nulluser"){
                      $("#error").fadeIn("slow");
                     
                        
                    }
                     
                },
                error: function(edit_data){
                    console.log("Oops...", "Operation failed.", "error");
                }
            });
        });


 // script for keeping track of downloaded topics
 $(document).on("click",".downloadz",function(){
    var projectId= document.getElementById("projectId").value;
      $.ajax({
    url:"model/classProcess.php",
    method:"POST",
    data: {
        projectId:projectId
    },
 success: function(data){
    
 console.log(data);
                }

});  
    
    });

//admin login
 $('#admin-btn').on('click', function(e){
        e.preventDefault();
        var frmData =  new FormData($('#adminlogForm')[0]);
            // alert(phone_num);
            $.ajax({
                type: "POST",
                cache: "false",
                async: "false",
                url: "../model/classProcess.php",
                processData: false,
                contentType: false,
                
                data: frmData,
                success: function(edit_data){
                    console.log(edit_data);
            
                    if(edit_data == "nulluser"){
                      alert("Invalid login Details");
                     
                        
                    }
                     
                },
                error: function(edit_data){
                    console.log("Oops...", "Operation failed.", "error");
                }
            });
        });





// initiate customers details
    $('#pay').on('click', function(e){
        e.preventDefault();
        var frmData =  new FormData($('#paymentForm')[0]);
            // alert(phone_num);
            $.ajax({
                type: "POST",
                cache: "false",
                async: "false",
                url: "model/classProcess.php",
                processData: false,
                contentType: false,
                
                data: frmData,
                success: function(edit_data){
                    console.log(edit_data);
                    if(edit_data == "successful"){
                     
$("#payment-box").hide();
$("#flutter-box").show();

                    
                        
                    }
                    if(edit_data == "nulluser"){
                      alert("Sorry something went wrong , Please submit correct data");
                     
                        
                    }
                     
                },
                error: function(edit_data){
                    console.log("Oops...", "Operation failed.", "error");
                }
            });
        });

/*
 function download_data(){
    var projectId= document.getElementById("projectId").value;
        $.ajax({url:"../model/processpagination.php",
                 method:"POST",
                 data :{
                     projectId:projectId
                 },
                  success: function(data){
    
                 $("#topics").html(data);
                
}


        });
    }
    */