@extends('layouts.app')
@section('template_title')
Viewing Form Data 
@endsection
@section('content')

<!-- Start Page Content -->
<!-- ============================================================== -->
                <div class="row">
                    <div class="col-12">
                         <div class="card">
                         <div class="card-header">

                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                Showing All Clients
                            </span>

                            <div class="btn-group pull-right btn-group-xs">
                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v fa-fw" aria-hidden="true"></i>
                                    <span class="sr-only">
                                        Show Client Management Menu
                                    </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#bulk_upload">
                                        <i class="fa fa-fw fa-file" aria-hidden="true"></i>
                                        Upload CSV
                                    </a>
                                <a href="{{route('create_client')}}" class="dropdown-item">
                                        <i class="mdi mdi-plus"></i>
                                        <span class="hide-menu"> New Client</span>
                                    </a>

                                    <a class="dropdown-item" href="{{url('/')}}/clients?status=ACTIVE">
                                        <i class="fa fa-fw fa-users" aria-hidden="true"></i>
                                        Active Clients
                                    </a>
                                    <a class="dropdown-item" href="{{url('/')}}/clients?status=INACTIVE">
                                        <i class="fa fa-fw fa-ban" aria-hidden="true"></i>
                                        Inactive Clients
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                 @if(Session::has('flash_msg'))
                                <div class="{{Session::get('class')}}">
                                {{Session::get('flash_msg')}}
                                </div>
                                @endif
                                <table class="table" id="form_data">
                                <thead>
                                <tr>
                                <th> SN</th>
                                <th> Name</th>
                                <th> Mobile </th>
                                <th>NDISNumber</th>
                                <th> Suburb </th>
                                <th> Status </th>
                                <th> Action </th>
                                </tr>
                                </thead>
                                <tbody>
                                    
                                @foreach($formdata as $key => $form)
                                <tr>
                                <td>{{++$key}}</td>
                                <td>{{$form->Salutation}} {{$form->FirstName}} {{$form->LastName}}</td>
                                <td>{{$form->Mobile}}</td>
                                <td>{{$form->NDISNumber}}</td>
                                <td>{{$form->Suburb}}</td>
            
                                <td><a href="javascript:void(0)" onclick="changeStatus('{{$form->id}}', '{{$form->Status}}')" id="status_{{$form->id}}">{{$form->Status}}</a>
                                </td>
                                <td>
                                <a href="{{url('/clients/view-form-data/'.base64_encode($form->id))}}" class="" target="_blank" data-id="{{$form->id}}"><i class="fa fa-eye"></i></a>
                                
                                <a href="{{url('/clients/edit/'.$form->id)}}" class=""><i class="fa fa-edit"></i></a>
                                
                                <a class="uploadDocs" href="javascript:void(0)" title="Upload Documents" data-id="{{$form->id}}">
                                <i class="fa fa-upload" aria-hidden="true"></i>
                                </a>
                                
                                @if(hasRole('admin'))
                                
                                <form method="POST" action="{{ route('delete_client', $form->id) }}" style="display:inline" onsubmit="return confirm('Are you sure?')">@csrf @method('DELETE')<button type="submit" class="btn btn-link p-0" title="Delete"><i class="fa fa-trash"></i></button></form>
                                @endif
                                 </td>
                                </tr>
                                @endforeach
                                </tbody>
                                </table>
                            </div>
                         </div>
                    </div>
                </div>
@include('modals.client.modal-client_upload_docs')
@include('scripts.forms-script')
@include('modals.client.client_bulk_upload')
@include('files.client_upload')
<!-- modal starts here  -->
 <!-- Modal content-->
    <!-- Modal -->
  <!-- <div class="modal fade" id="formDetails" role="dialog">
    <div class="modal-dialog" style="max-width: 700px"> -->
    
      <!-- Modal content-->
      <!-- <div class="modal-content">
        <div class="modal-header">
          
          <h4 class="modal-title">Form Details</h4>
        </div>
        <div class="modal-body" id="single_form_data">

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
  
</div> -->

<!-- modal ends here -->
<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@endsection

@section('footer_scripts')
<script>
$(document).ready( function () {
    $('#form_data').DataTable( {
        dom: 'Bfrtip',
        buttons: [
             'excel', 'pdf', 'print'
        ]
    } );
} );

//upload modal starts here 

          $(document).on('click', '.uploadDocs', function(){
            id = $(this).attr('data-id');
            $("#client_id").val(id); 
            $("#uploadDocs").modal('toggle');
          })
//upload modal ends here

// $(document).on('click', '.more_details', function(){
//         id = $(this).attr('data-id');
//          $.post("",
//         {
//            id   : id,
//           _token: "{{csrf_token()}}"
//         },
//         function(data,status){
//           $("#single_form_data").html(data);
//           $("#formDetails").modal('toggle');
//         });
//     });

 function changeStatus(user_id, status)
        {          

                $.confirm({
                title: 'Please Confirm!',
                content: 'Are you sure you want to change the status!',
                buttons: {
                confirm: function () {
                    $.post("{{route('clientChangeStatus')}}",
                    {
                     user_id: user_id,
                     status : status,
                    _token : "{{csrf_token()}}"
                    },
                    function(data,status){
                           $.alert("Status changed to "+data); 
                           $("#status_"+user_id).html(data);
                           var func = '"'+user_id+'","'+data+'"';
                           $("#status_"+user_id).attr('onclick', 'changeStatus('+func+')');
                    });
                }, 
                cancel: function () {
                    },
                }
            });   
        }
</script>
@endsection
