   // displaying project topic listing
    function fetch_data(page){
        $.ajax({url:"../model/processpagination.php",
                 method:"POST",
                 data :{
                    page:page
                 },
                  success: function(data){
    
                 $("#topics").html(data);
                
}


        });
    }

    fetch_data();

    
    
    $(document).on("click",".page-item",function(){
        var page= $(this).attr("id");
        fetch_data(page);
    });
/---------------------------------------/
      // displaying latest topic
    function display_data(searchText){
$.ajax({
    url:"../model/search.php",
    method:"POST",
    data: {
        searchText:searchText
    },
 success: function(data){
    
 $("#latest-topics").html(data);
                }

});
}

 display_data();


  // displaying project topic listing in dashboard
    function fetches_data(pages){
        $.ajax({url:"../model/dashboarddisplay.php",
                 method:"POST",
                 data :{
                    pages:pages
                 },
                  success: function(data){
    
                 $("#Topicz").html(data);
                
}


        });
    }

    fetches_data();
