<!-- Modal -->
<div class="modal fade" id="file_upload2" role="dialog" style="z-index:999999999999999999999! important;">
   <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header modal-dialog-centered" role="document">
            <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
            <h4 class="modal-title">Upload File</h4>
         </div>
         <div class="modal-body">
           <form action="{{route('file_upload2')}}" class="dropzone"> @csrf 
            <div class="dz-default dz-message"><span><style>        .dz-message{text-align:center;margin:0 auto;line-height:47px}.msg-title{font-size:20px}.msg-option{font-size:12px}.msg-button{border-radius:2px;font-size:17px;height:27px;min-width:54px;outline:0;padding:15px;margin-bottom:5px;text-align:center;white-space:nowrap;border:1px solid rgba(0,0,0,.1);color:#444;background-color:#F1F1F1;cursor:pointer}        </style>    
            <div class="dz-message"><span class="msg-title">Drop files anywhere to upload</span><br>        <span class="msg-option">or</span><br>        <span class="msg-button">Select Files</span><br>        <span>Maximum Upload Size: 100MB/file</span>   <br><span>Max 5 Files at once</span>  
            <br><span>Supported Format : JPG,PNG,PDF,DOC,DOCX</span>
          </div></span>
          </div>
            <input type="hidden" name="client_id" id="client_id2" value="">
            <input type="hidden" name="table_name" value="client_files">
           </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" id="close-file_upload2">Close</button>
         </div>
      </div>
   </div>
</div>
<script>
   $(document).ready(function(){
     $(".select_file").click(function(){
       $("#file_upload2").modal('toggle');
             //$("#my-awesome-dropzone").click();
             client_id = $('#client_id').val(); 
             $("#client_id2").val(client_id);
         });
   });
   $(document).on('click', '#close-file_upload2', function(){
     $("#file_upload2").modal('toggle');
   });
</script>

<script>
  function setHtmlValue(file_id, file_name)
  {
    del_html = file_name+" <a href='javascript:void(0)' class='del_file' data-file_id='"+file_id+"'><i class='fa fa-trash'></i></a>";
    html =  '<div class="col-md-4">'+del_html+'</div><div class="col-md-4"><input type ="date" name="issue_date_'+file_id+'" class="form-control datepicker" autocomplete="off" placeholder="Issue Date*"></div><div class="col-md-4"><input type ="date" name="expiry_date_'+file_id+'" class="form-control datepicker" placeholder="Expiry Date*"  autocomplete="off"></div>';
    return html; 
  }
   // dropzone extra javascript starts here perform task when dropzone script triggers 
   Dropzone.autoDiscover = false;
   $(document).ready(function(){
   //dropzone code starts here  
   var myDropZone = $(".dropzone").dropzone({
   maxFilesize: 100, // MB
   maxFiles: 5,
   timeout: 0,
   maxfilesexceeded: function(file) {
       this.removeAllFiles();
       this.addFile(file);
   },
   acceptedFiles: "image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, xls, xlxs",
   init: function () {
   
     this.on('sending', function(file, xhr, formData) {
       var path="{{url('/')}}/images/loding.gif";
       $('#loading').attr("src", path);
       $('#loading').css("background-size", "cover");
       $('#loading').fadeIn(250);
     })
   this.on("complete", function (file) {
   
       if (this.getUploadingFiles().length === 0 && this.getQueuedFiles().length === 0) {
         $('#loading').fadeOut();
       }
   });
   
   this.on("success", function (file, response) {
   
       //if (this.getUploadingFiles().length === 0 && this.getQueuedFiles().length === 0) {
       arr = JSON.parse(response);
       console.log(arr);
           fid = arr['file_id']; //this value is from database
           arrp = [];
               arrp.push(fid);
               $("#file_ids").each(function(){
                 val = $(this).val(); 
                 arrp.push(val);
               });
               console.log(arrp);
           
           $("#file_ids").val(arrp); // set value of new array into html 
          html = setHtmlValue(arr['file_id'], arr['file_name']);
          $("#file_div").append(html);
          $('#file_upload').modal('toggle');
       //}
   });
   
   }
   });
   });
   //dropzone codes ends here 
   
   $(document).on('click', '.del_file', function(){
     file_id = $(this).attr('data-file_id');
     var arrp = $('#file_ids').val();
     arrp = arrp.replace(file_id+',', '');
     console.log(arrp);
     $("#file_ids").val(arrp);
     $(this).parent().parent().hide(); 
   }); 

   
</script>