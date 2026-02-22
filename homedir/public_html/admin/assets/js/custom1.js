$().ready(function() {
    $( "#city" ).change(function() {
    	var city = $( "#city" ).val();

       	$.ajax({ url: "SearchRegion.php",
         data: {city_id: city},
         type: 'get',
         async: false,
         success:
         function(msg) {
         	$('#zone').find('option').remove().end();
         	var zone = jQuery.parseJSON(msg);
         	for(var i = 0 ; i < zone.length ; i++)
         	{
         		$('#zone').append('<option value="'+zone[i].id+'">'+zone[i].zone+'</option>');
         	}
       	 }
        });
    	

	});
	});