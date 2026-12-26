@extends('layouts.app')

@section('template_title')
  {!! trans('usersmanagement.showing-user', ['name' => e($user->FirstName)]) !!}
@endsection


@section('content')

<!-- left side starts here  -->
<div class="left-part bg-white fixed-left-part">
              <!-- Mobile toggle button -->
              <a class="ti-menu ti-close btn btn-success show-left-part d-block d-md-none" href="javascript:void(0)"></a>
              <!-- Mobile toggle button -->
              <div class="p-15">
                  <h4>Fixed Sidebar</h4>
              </div>
              <div class="scrollable position-relative" style="height:100%;">
                  <hr>
                  <div class="p-15">
                      <h5 class="card-title">Documents / Service</h5>
                      @foreach($category as $cat)
                      <p><a href="javascript:void(0)" onclick="showDetails('{{$cat->id}}')"> {{$cat->name}}</a></p>
                      @endforeach
                      <p><br><br><br></p>
                  </div>
                  
              </div>
</div>

<!-- left side ends here  -->

<!-- right side starts here  -->
@if(!empty($errors->all()))
@foreach ($errors->all() as $message) {
    {{$message}}<br>
@endforeach
@endif
<div class="right-part">
              <div class="p-20">
                  <div class="card">
                     <div class="card-header">

                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                Client Details
                            </span>

                            <div class="btn-group pull-right btn-group-xs">
                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v fa-fw" aria-hidden="true"></i>
                                    <span class="sr-only">
                                        {!! trans('usersmanagement.users-menu-alt') !!}
                                    </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                   
                                    <a href="{{ url('/clients') }}" class="dropdown-item" data-toggle="tooltip" data-placement="left" title="{{ trans('usersmanagement.tooltips.back-users') }}">
                  <i class="fa fa-fw fa-mail-reply" aria-hidden="true"></i>
                 Back to Clients
                </a>
                
                    <a href="{{url('/')}}/clients/edit/{{$user->id}}" class="dropdown-item" data-toggle="tooltip" data-placement="top" title="{{ trans('usersmanagement.editUser') }}">
                      <i class="fa fa-edit fa-fw" aria-hidden="true"></i> <span class="hidden-xs hidden-sm hidden-md"> Edit Client </span>
                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="card-body">
                       @if(Session::has('flash_msg'))
                                <div class="{{Session::get('class')}}">
                                  @php $msgs = Session::get('flash_msg')  @endphp
                                  {{$msgs}}
                                </div>
                            @endif
                          <div class="row">
                              <div class="col-sm-4">
                                <table>
                                <tr><th>Name :</th> <td>{{@$user->Salutation}} {{@$user->FirstName}}  {{@$user->LastName}}</td></tr>
                                <tr><th>Email :</th> <td>{{@$user->Email}}</td></tr>
                                <tr><th>AdditionalEmails :</th> <td>{{@$user->AdditionalEmails}}</td></tr>
                                <tr><th>Phone :</th> <td>{{@$user->Phone}}</td></tr>
                                <tr><th>Mobile :</th> <td>{{@$user->Mobile}}</td></tr>
                                <tr><th>Date of Birth :</th> <td>{{@$user->DOB}}</td></tr>
                                <tr><th>ExitOrDeceasedDate :</th> <td>{{@$user->ExitOrDeceasedDate}}</td></tr>
                                </table>
                              </div>
                              <div class="col-sm-4">
                              <table>
                                <tr><th>ServiceRegion :</th> <td>{{@$user->ServiceRegion}} {{@$user->FirstName}}  {{@$user->LastName}}</td></tr>
                                <tr><th>PlanStartDate :</th> <td>{{@$user->PlanStartDate}}</td></tr>
                                <tr><th>PlanEndDate :</th> <td>{{@$user->PlanEndDate}}</td></tr>
                                <tr><th>NDISNumber :</th> <td>{{@$user->NDISNumber}}</td></tr>
                                <tr><th>ServiceType :</th> <td>{{@$user->ServiceType}}</td></tr>
                                <tr><th>Note:</th> <td>{{@$user->Note}}</td></tr>
                               <tr><th>AgreementSignedDate :</th> <td>{{@$user->AgreementSignedDate}}</td></tr>
                                </table>
                              </div>
                              <div class="col-sm-4">
                               <table>
                                <tr><th>Address1 :</th> <td>{{@$user->Address1}} {{@$user->FirstName}}  {{@$user->LastName}}</td></tr>
                                <tr><th>Address2 :</th> <td>{{@$user->Address2}}</td></tr>
                                <tr><th>Suburb :</th> <td>{{@$user->Suburb}}</td></tr>
                                <tr><th>State :</th> <td>{{@$user->State}}</td></tr>
                                <tr><th>Postcode :</th> <td>{{@$user->Postcode}}</td></tr>
                                <tr><th>MonthlyStatementOptOut :</th> <td>{{@$user->MonthlyStatementOptOut}}</td></tr>
                               
                                
                                <tr><th>PlanManagementCurrentRate :</th> <td>{{@$user->PlanManagementCurrentRate}}</td></tr>
                               
                                </table>
                              </div>
                            </div>
                      </div>
                  </div>
                  <div id="docs"></div>

              </div>
</div>
<!-- right side ends here  -->



@include('modals.modal-delete') 
@include('modals.modal-upload_docs')
@endsection

@section('footer_scripts')
  @include('scripts.delete-modal-script')
  @if(config('usersmanagement.tooltipsEnabled'))
    @include('scripts.tooltips')
  @endif
  <script>
    function showDetails(cat_id)
    {
      user_id = {{$user->id}}; 
    $.post("{{route('clientDocumentDetails')}}",
    {
      client_id: user_id,
      category_id: cat_id,
      _token : "{{csrf_token()}}"
    },
    function(data,status){
      $("#docs").html(data);
    });  
    }

    function showPerformance(user_id)
    {
       $.post("{{route('performanceDetails')}}",
        {
          user_id: user_id,
          _token : "{{csrf_token()}}"
        },
        function(data,status){
          $("#docs").html(data);
        });
    }

    function showReference(user_id)
    {
        $.post("{{route('referenceDetails')}}",
        {
          user_id: user_id,
          _token : "{{csrf_token()}}"
        },
        function(data,status){
          $("#docs").html(data);
        });
    }
  </script>
   <script>
        $(document).on('click','.uploadDocs', function(){
            id = $(this).attr('data-id');
            $("#user_id").val(id);
            $("#uploadDocs").modal('toggle');
        });
      </script>
@endsection
