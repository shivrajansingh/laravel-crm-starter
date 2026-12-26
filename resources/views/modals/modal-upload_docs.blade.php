<div class="modal fade modal-danger" id="uploadDocs" role="dialog" aria-labelledby="confirmDeleteLabel" aria-hidden="true" tabindex="-1">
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
      {{Form::open(['url'=>route('uploadDocuments')])}}
      <div class="modal-body">
          <div class="form-body">
              <div class="row">
                  <div class="col-md-6">
                      <div class="form-group">
                          <input type="text" name="subject" class="form-control" placeholder="Subject*" required>
                      </div>
                  </div>
                  <div class="col-md-6">
                      <div class="form-group">
                          <input type ="text" name="description" class="form-control" placeholder="Description">
                      </div>
                  </div>
                  
                  <div class="col-md-6">
                      <div class="form-group">
                          <label>Reminder Status*: </label>
                          On <input type ="radio" name="reminder_status" value="on" required>
                          Off <input type ="radio" name="reminder_status" value="off" required>
                      </div>
                  </div>
                  <div class="col-md-6">
                      <div class="form-group">
                          <select name="category_id" class="form-control" required>
                          <option value=""> Select Category*</option>
                          @foreach($category as $cat)
                          <option value="{{$cat->id}}">{{$cat->name}}</option>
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
              <div id="file_div" class="row">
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
            </div>
            <input type="hidden" id="file_ids" name="file_ids" value="">
            <input type="hidden" name="user_id" class="user_id" id="user_id" value="">
            <input type="hidden" name="uploaded_by" value="{{get('id')}}">
          </div>
          <div class="modal-footer">
            {!! Form::button('Cancel', array('class' => 'btn btn-outline pull-left btn-light', 'type' => 'button', 'data-dismiss' => 'modal' )) !!}
            {!! Form::button('Save', array('class' => 'btn btn-success pull-right', 'type' => 'submit')) !!}
          </div>
      </div>
      {{Form::close()}}
    </div>
 </div>
</div>
@include('files.upload')

