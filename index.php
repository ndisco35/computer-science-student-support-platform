<?php
// Simple PHP router
define('BASE_PATH',__DIR__. '/');
define('BASE_URL','/cshelpa/');
// Get the request path (remove query string if exists)
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove leading slash and sanitize
$request = trim($request, '/');
$request = preg_replace('#^cshelpa/?#','',$request);
// Default page
if ($request === '' || $request === 'home') {
    require "view/home.php";
} elseif ($request === 'download') {
    require BASE_PATH. "view/download.php";
} elseif ($request === 'initiate_payment') {
    require  BASE_PATH. "view/initiate_payment.php";
}
elseif ($request === 'pastquestion') {
    require  BASE_PATH."view/pastquestion.html";
}
elseif ($request === 'project_display') {
    require  BASE_PATH. "view/project_display.php";
} elseif ($request === 'projectlist') {
    require  BASE_PATH. "view/projectlist.php";
}
elseif ($request === 'verify_payment') {
    require "view/verify_payment.php";
}
elseif ($request === 'courehandout') {
    require  BASE_PATH. "view/courehandout.php";
}
elseif ($request === 'about') {
    require  BASE_PATH."pages/about.php";
}
elseif ($request === 'assingnment') {
    require  BASE_PATH."pages/assingnment.php";
}
elseif ($request === 'career') {
    require  BASE_PATH."pages/career.php";
}
elseif ($request === 'contact') {
    require  BASE_PATH."pages/contact.php";
}
elseif ($request === 'memberLogin') {
    require  BASE_PATH."pages/memberLogin.php";
}
elseif ($request === 'proposal') {
    require  BASE_PATH."pages/proposal.php";
}
elseif ($request === 'registration') {
    require  BASE_PATH. "pages/registration.php";
}
elseif ($request === 'response') {
    require  BASE_PATH."pages/response.php";
}

elseif ($request === 'admin_dashboard') {
    require  BASE_PATH."admin/admin_dashboard.php";
}
elseif ($request === 'adminLogin') {
    require  BASE_PATH."admin/adminLogin.php";
}
elseif ($request === 'courseAction') {
    require  BASE_PATH."admin/courseAction.php";
}
elseif ($request === 'handout') {
    require  BASE_PATH. "admin/handout.php";
}
elseif ($request === 'members') {
    require  BASE_PATH."admin/members.php";
}
elseif ($request === 'project_edit') {
    require  BASE_PATH."admin/project_edit.php";
}
elseif ($request === 'projectform') {
    require  BASE_PATH."admin/projectform.php";
}
elseif ($request === 'question') {
    require  BASE_PATH."admin/question.php";
}
elseif ($request === 'questionAction') {
    require  BASE_PATH. "admin/questionAction.php";
}
elseif ($request === 'search_topic') {
    require  BASE_PATH."admin/search_topic.php";
}
elseif ($request === 'search') {
    require  BASE_PATH."model/search.php";
}
elseif ($request === 'classProcess') {
    require  BASE_PATH."model/classProcess.php";
}
elseif ($request === 'cshelpaClass') {
    require  BASE_PATH."model/cshelpaClass.php";
}
 else{
    // 404 Page
    http_response_code(404);
   // echo "<h1>404 - Page Not Found</h1>";
    require  BASE_PATH."pages/error.html";

}
