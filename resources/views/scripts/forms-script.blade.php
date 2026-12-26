<script>
//removing extra spaces from options 
$(document).on('keyup', '#category_name', function(){
    sub = $(this).val();
    slug  = (sub.replace(/ /g, '_')).toLowerCase();
     $("#slug").val(slug); 
});
</script>