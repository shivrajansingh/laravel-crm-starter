<!-- modal starts here  -->
<!-- Modal -->
<div id="bulk_upload" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Bulk Upload</h4>
      </div>
      <div class="modal-body">
        {{Form::open(['url'=>route('user_bulk_upload'), 'files'=>'true'])}}
        {{Form::file('csv_file', array('class'=>'form-control', 'required'=>'required'))}}
        {{Form::submit('Upload File', array('class'=>'btn btn-primary'))}}
        <a class="btn btn-success" href="{{url('files/employees-sample.csv')}}">Download Sample</a>
        {{Form::close()}}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!-- modal ends here  -->