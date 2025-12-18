<?php

    require  "cshelpaClass.php";
    // Initiatie class
    $cshelpa_Object = new cshelpaClass();
    // Save membership info
    if(!empty($_POST['fullname']) && !empty($_POST['email']) && !empty($_POST['Institution']) && !empty($_POST['InstitutionType'])){
        $cshelpa_Object->member_registration($_POST);
        return;
    }
    // add project
    // if(!empty($_POST['P_title']) && !empty($_POST['P_level']) && !empty($_POST['P_body']) && !empty($_POST['P_doc'])){
        if(!empty($_POST['P_title'])){
        $cshelpa_Object->add_Project($_POST);
        return;
    }
// adding new course material
     if(!empty($_POST['cCode'])){
        $cshelpa_Object->add_Course($_POST);
        return;
    }

// adding new course pastquestion
     if(!empty($_POST['qTitle'])){
        $cshelpa_Object->add_Question($_POST);
        return;
    }

    // submitting proposal
     if(!empty($_POST['Fullname'])){
        $cshelpa_Object->add_Proposal($_POST);
        return;
    }

// submitting CONTACT FORM
     if(!empty($_POST['msgbody'])){
        $cshelpa_Object->add_Contact($_POST);
        return;
    }
     //  member LOGIN METHOD
    if(!empty($_POST['accessPin'])){
        $cshelpa_Object->Login($_POST);
        return;
    }
     // downloads records METHOD
    if(!empty($_POST['projectId'])){
        $cshelpa_Object->add_downloads($_POST);
        return;
    }

     //  admin LOGIN METHOD
    if(!empty($_POST['username'])){
        $cshelpa_Object->adminLogin($_POST);
        return;
    }
      //  admin LOGIN METHOD
    if(!empty($_POST['first-name'])){
        $cshelpa_Object->add_customer($_POST);
        return;
    }
    ?>