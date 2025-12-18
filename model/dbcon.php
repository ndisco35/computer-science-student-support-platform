  <?php

   $servername = "localhost";
     $username = "root";
     $password = "";
     $dbname = "cshelpadb";
     $con;
    // public $form_no;

    // Set connection with server

        $con = new mysqli($servername, $username, $password, $dbname);
        if($con->connect_error){
            die($con->connect_error);
        }
        ?>