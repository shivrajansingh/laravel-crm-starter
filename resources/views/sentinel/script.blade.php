<script>
jQuery(function($) {
$('#autoId_all').click(function() {
    var checked=this.checked;
    $("input[name='autoId\[\]']").each(function() {this.checked=checked;});
});
$("input[name='autoId\[\]']").click(function() {
    $('#autoId_all').prop('checked', $("input[name='autoId\[\]']").length==$("input[name='autoId\[\]']:checked").length);
});
});
//getting the checkboxes ids 
var getCheckBoxes = function( inputName ){
  var pubIds = [];
  $('input[name="'+inputName+'[]"]:checked:enabled').each(function(i){
    pubIds[i] = $(this).val();
  });
  return pubIds;
};
var ids = getCheckBoxes('autoId'); 
function deleteSentinel()
{
    var ids = getCheckBoxes('autoId'); 
    if(ids.length == 0)
    {
        $.alert('Please Select atleast one sentinel'); 
    }
    else
    {
$.confirm({
    title: 'Please Confirm!',
    content: 'It cannot be undone!',
    buttons: {
        confirm: function () {
            $.post("{{route('deleteSentinel')}}",
        {
        ids: ids,
        _token: "{{csrf_token()}}"
        },
        function(data,status){
        alert("Data: " + data + "\nStatus: " + status);
        location.reload(); 
        });
        },
        cancel: function () {
           
        }
    }
});

    } 


}


function deleteClientSentinel()
{
    var ids = getCheckBoxes('autoId'); 
    if(ids.length == 0)
    {
        $.alert('Please Select atleast one sentinel'); 
    }
    else
    {
$.confirm({
    title: 'Please Confirm!',
    content: 'It cannot be undone!',
    buttons: {
        confirm: function () {
            $.post("{{route('deleteClientSentinel')}}",
        {
        ids: ids,
        _token: "{{csrf_token()}}"
        },
        function(data,status){
        alert("Data: " + data + "\nStatus: " + status);
        location.reload(); 
        });
        },
        cancel: function () {
           
        }
    }
});

    } 


}
</script>

<script>
$(document).ready( function () {
    $('#form_data').DataTable({
        dom: 'Bfrtip',
        buttons: [
             'excel', 'pdf', 'print'
        ]
    } );
} );
</script>