<div class="modal fade modal-danger" id="editUploadDocs" role="dialog" aria-labelledby="confirmDeleteLabel" aria-hidden="true" tabindex="-1">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Upload Documents
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
          <span class="sr-only">close</span>
        </button>
      </div>
      {{Form::open(['url'=>route('clientEditUploadDocuments')])}}
      <div class="modal-body">
           <div class="form-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <input type="text" name="subject" class="form-control" placeholder="Subject*" value='{{@$documents->subject}}' required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <input type ="text" name="description" class="form-control" placeholder="Description" value='{{@$documents->description}}'>
                    </div>
                </div>
                
         <!--        <div class="col-md-6">
                    <div class="form-group">
                        <label>Reminder Status: </label>
                        On <input type ="radio" name="reminder_status" value="on" {{(@$documents->reminder_status == 'on') ? 'checked' : ''}} required>
                        Off <input type ="radio" name="reminder_status" value="off" {{(@$documents->reminder_status == 'off') ? 'checked' : ''}} required>
                    </div>
                </div> -->
                <div class="col-md-6">
                    <div class="form-group">
                        <select name="category_id" class="form-control" required>
                        <option value=""> Select Category*</option>
                        @foreach($category as $cat)
                        <option value="{{$cat->id}}" {{(@$documents->category_id == $cat->id) ? 'selected' : ''}}>{{$cat->name}}</option>
                        @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                      <a style="color:white" class="btn btn-primary select_file"> Select Files</a>
                  </div>
              </div>
              </div> 

              <div class="row" id="file_div">
                <div class="col-md-4">
                      <div class="form-group">
                          File Name
                      </div>
                  </div>
                  <div class="col-md-4">
                      <div class="form-group">
                         Issue Date
                      </div>
                  </div>
                  <div class="col-md-4">
                      <div class="form-group">
                          Expiry Date
                      </div>
                  </div>
              </div>
              
               <?php $file_ids = ''; ?>
                @if(is_array($files))
                @foreach($files as $file)
                @php
                $file_ids .= $file->id.','
                @endphp
                <div class="row">
                <div class="col-md-4">
                      <div class="form-group">
                         {{$file->file_name}} <a href="javascript:void(0)" class="del_file_edit" data-file_id="{{$file->id}}"><i class="fa fa-trash"></i></a>
                      </div>
                </div>
                  <div class="col-md-4">
                      <div class="form-group">
                           <input type ="date" name="issue_date_{{$file->id}}" class="form-control datepicker" placeholder="Issue Date*" value='{{@$file->issue_date}}' >
                      </div>
                  </div>
                  <div class="col-md-4">
                      <div class="form-group">
                           <input type ="date" name="expiry_date_{{$file->id}}" class="form-control datepicker" placeholder="Expiry Date*" value='{{@$file->expiry_date}}'>
                      </div>
                  </div>
                </div>
               @endforeach
              @endif
              
        </div>
        <input type="hidden" id="file_ids" name="file_ids" value="{{$file_ids}}">
        <input type="hidden" name="client_id" id="client_id" value="{{@$documents->client_id}}">
        <input type="hidden" name="id" value="{{@$documents->id}}">
        <input type="hidden" name="uploaded_by" value="{{get('id')}}">
      <div class="modal-footer">
        {!! Form::button('Cancel', array('class' => 'btn btn-outline pull-left btn-light', 'type' => 'button', 'data-dismiss' => 'modal' )) !!}
        {!! Form::button('Save', array('class' => 'btn btn-success pull-right', 'type' => 'submit')) !!}
      </div>
      {{Form::close()}}
    </div>
  </div>
</div>
</div>
<script>
$(document).on('click', '.del_file_edit', function(){
     file_id = $(this).attr('data-file_id');
     var arrp = $('#file_ids').val();
     arrp = arrp.replace(file_id+',', '');
     console.log(arrp);
     $("#file_ids").val(arrp);
     $(this).parent().parent().parent().hide(); 
   }); 
   </script>
@include('files.client_upload')
