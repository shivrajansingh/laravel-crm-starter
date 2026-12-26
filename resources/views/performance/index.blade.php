@extends('layouts.app')
@section('template_title')
Employee Performance Reports
@endsection
@section('content')
<!-- Start Page Content -->
<!-- ============================================================== -->
              <div class="card-group">
                    <!-- Column -->
                    <!-- Column -->
                    <div class="card">
                    <div class="card-header">

                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                Employee Performance Reports
                            </span>

                            <div class="btn-group pull-right btn-group-xs">
                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v fa-fw" aria-hidden="true"></i>
                                    <span class="sr-only">
                                        Employee Performance Reports
                                    </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(-125px, 35px, 0px);">
                                        <form method="POST" action="{{ route('bulk_delete_performance') }}" id="bulk-delete-form" onsubmit="return confirm('Are you sure? All selected data will be deleted and cannot be recovered')">@csrf<input type="hidden" name="ids" id="bulk-delete-ids" value=""><button type="submit" class="dropdown-item"><i class="fa fa-trash" aria-hidden="true"></i> Delete All</button></form>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class="card-body">
                            @if(Session::has('flash_msg'))
                            <div class="{{Session::get('class')}}">
                            {{Session::get('flash_msg')}}
                            </div>
                            @endif
                                <table class="table" id="form_data">
                                    <thead>
                                    <tr>
                                    <th><input type="checkbox" id="autoId_all"></th>
                                    <th>Employee Name</th>
                                    <th>Date of Review</th>
                                    <th>Position</th>
                                    <th>Date of Last Review</th>
                                    <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($data as $value)
                                    <tr>
                                    <td><input type="checkbox" value="{{$value->id}}" name="autoId[]"></td>
                                    <td>{{$value->employee_name}}</td>
                                    <td>{{$value->date_of_review}}</td>
                                    <td>{{$value->position}}</td>
                                    <td>{{$value->date_of_last_review}}</td>
                                    <td><a href="{{url('/performance/view')}}/{{base64_encode($value->id)}}" target="_blank"><i class="fa fa-eye"></i></a>
                                    <form method="POST" action="{{ route('delete_performance', base64_encode($value->id)) }}" style="display:inline" onsubmit="return confirm('Are you sure, you want to delete this record')">@csrf @method('DELETE')<button type="submit" class="btn btn-link p-0" title="Delete"><i class="fa fa-trash"></i></button></form>
                                    </td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                        </div>
                    </div>
              </div>

            
<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@endsection

@section('footer_scripts')
<script>
$(document).ready( function () {
    $('#form_data').DataTable(
         {
        dom: 'Bfrtip',
        buttons: [
             'excel', 'pdf', 'print'
        ]
    } 
        );
} );
</script>

//checkbox 
<script>
jQuery(function($) {
$('#autoId_all').click(function() {
    var checked=this.checked;
    $("input[name='autoId\[\]']").each(function() {this.checked=checked;});
    appendIdtoUrl();
});
$("input[name='autoId\[\]']").click(function() {
    $('#autoId_all').prop('checked', $("input[name='autoId\[\]']").length==$("input[name='autoId\[\]']:checked").length);
    appendIdtoUrl();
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

function appendIdtoUrl()
{
   var ids_arr = getCheckBoxes('autoId'); 
   id = ids_arr.join();
   $("#bulk-delete-ids").val(id);
}
</script>
@endsection