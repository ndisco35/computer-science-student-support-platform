<!DOCTYPE html>

<html>
<title>cshelpa project uploading form</title>
  <head>
   
 <meta charset="utf-8" />
 
 <link rel="stylesheet" href="../view/css/forms.css" type="text/css" />
 
 <link rel="stylesheet" href="../view/css/bootstrap.min.css" type="text/css" />
 
<link rel="stylesheet" href="../view/awesome font/css/font-awesome.min.css">
 <script src="../view/jquery.js"></script>
 <script src="https://cdn.tiny.cloud/1/s8z734y8j6lhhxojcllqalv8tsx6b6fljbqlaf6lzollyi9v/tinymce/8/tinymce.min.js"></script>
 <script type="text/javascript">
    tinymce.init({
      selector:'#P_body',
      plugins:'lists link image table code',
      toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignrift | bullist numlist | link image | code ',
      menu: false,
      setup: function (editor){
         editor.on('change', function(){
            tinymce.triggerSave();
         });
      }

    });
 </script>
 <style type="text/css">
body{
   background-image:url('../view/images/form.jpg');
   background-size:cover;

background-position: center;

background-attachement:fixed;

background-repeat:no-repeat;

}
label{color:black;}
 </style>
 </head>
 <body>

</div>
<div class="form-container" style="height: 920px; background: white;" >

<div class="form-header"><div>
      <a href="admin_dashboard.php" class="icon-a"
 ><i class="fa fa-dashboard "></i> &nbsp;&nbsp;Dashboard</a></div>
 <div><h5 style="color:darkgreen;">/Projection Uploading Form</h5></div>
</div><br>
<!-- input controls start -->
<div class="form-controls">
   <form id="projectForm">
<label class="input-label">
   Project Title
</label><br>
<input type="text" name="P_title" id="P_title"  class="txt" required/></div><br>
<div class="form-controls">
<label class="input-label">
   Project Level
</label><br>
<select name="P_level" id="P_level" class="txt" required/>
<option>HND/BSC</option>
<option>ND</option></select>
</div><br>

<div class="form-controls">
<label class="input-label">
   Body
</label><br>
<textarea name="P_body" id ="P_body"  value="God is wonderful" required/></textarea>
</div><br>
<div class="form-controls">
<label class="input-label">
   Upload Doc(doc,pdf,docx)
</label><br>
<input type="file" name="P_doc" id="P_doc" class="input-txt" required/></div><br>

<button class="btn btn-success"  id="project-btn" style="width:200px;">Publish</button>
</div>
<!-- input controls ends -->
</form>
<script src="../controller/AjaxRequest.js"></script>
 </body>
 </html>
