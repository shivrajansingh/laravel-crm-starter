@extends('layouts.app')

@section('template_title')
  {!! trans('usersmanagement.showing-user', ['name' => e($user->name)]) !!}
@endsection

@php
  $levelAmount = trans('usersmanagement.labelUserLevel');
  if ($user->level() >= 2) {
    $levelAmount = trans('usersmanagement.labelUserLevels');
  }
@endphp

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
                  <div class="p-15">
                      <h5 class="card-title"> {{$user->first_name}} {{$user->last_name}}'s Profile</h5>
                      <img src="@if ($user->profile && $user->profile->avatar_status == 1) {{ url('/') }}/{{ ltrim($user->profile->avatar, '/') }} @else {{ Gravatar::get($user->email) }} @endif" alt="{{ $user->name }}" class="img-fluid">
                      <!-- <p class="m-t-10">This is example text to build on the card title and make up the bulk of the card's content.</p>
                      <button type="button" class="btn waves-effect waves-light btn-info">Info</button> -->
                  </div>
                  <hr>
                  <div class="p-15">
                      <h5 class="card-title">Documents / Service</h5>
                      @foreach($category as $cat)
                      <p><a href="javascript:void(0)" onclick="showDetails('{{$cat->id}}')"> {{$cat->name}}</a></p>
                      @endforeach
                      <p><a href="javascript:void(0)" onclick="showPerformance('{{$user->id}}')"> Performance Data</a></p>
                      <p><a href="javascript:void(0)" onclick="showReference('{{$user->id}}')"> Reference Data</a></p>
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
                                User Details
                            </span>

                            <div class="btn-group pull-right btn-group-xs">
                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v fa-fw" aria-hidden="true"></i>
                                    <span class="sr-only">
                                        {!! trans('usersmanagement.users-menu-alt') !!}
                                    </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                   
                                    <a href="{{ route('users') }}" class="dropdown-item" data-toggle="tooltip" data-placement="left" title="{{ trans('usersmanagement.tooltips.back-users') }}">
                  <i class="fa fa-fw fa-mail-reply" aria-hidden="true"></i>
                  {!! trans('usersmanagement.buttons.back-to-users') !!}
                </a>
                <a href="{{ url('/profile/'.$user->name) }}" class="dropdown-item" data-toggle="tooltip" data-placement="left" title="{{ trans('usersmanagement.viewProfile') }}">
                      <i class="fa fa-eye fa-fw" aria-hidden="true"></i> <span class="hidden-xs hidden-sm hidden-md"> {{ trans('usersmanagement.viewProfile') }}</span>
                    </a>
                    <a href="{{url('/')}}/users/{{$user->id}}/edit" class="dropdown-item" data-toggle="tooltip" data-placement="top" title="{{ trans('usersmanagement.editUser') }}">
                      <i class="fa fa-edit fa-fw" aria-hidden="true"></i> <span class="hidden-xs hidden-sm hidden-md"> {{ trans('usersmanagement.editUser') }} </span>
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
                                <tr><th>Name :</th> <td>{{$user->first_name}}  {{$user->last_name}}</td></tr>
                                <tr><th>Email :</th> <td>{{$user->email}}</td></tr>
                                <tr><th>Date of Birth :</th> <td>{{$user->date_of_birth}}</td></tr>
                                <tr><th>Gender :</th> <td>{{$user->gender}}</td></tr>
                               
                                </table>
                              </div>
                              <div class="col-sm-4">
                               <table>
                                <tr><th>Next Of kin :</th> <td>{{$user->next_of_kin}}</td></tr>
                                <tr><th>Emergency Contact :</th> <td>{{$user-> emergency_contact}}</td></tr>
                                 <tr><th>Phone :</th> <td>{{$user->phone}}</td></tr>
                                <tr><th>Home Address :</th> <td>{{$user->  home_address}}</td></tr>
                                
                                </table>
                              </div>
                              <div class="col-sm-4">
                                <table>
                                <tr><th>Start Date :</th> <td>{{$user->start_date}}</td></tr>
                                <tr><th>Termination Date :</th> <td>{{$user->termination_date}}</td></tr>
                                <tr><th>Created At :</th> <td>{{$user->created_at}}</td></tr>
                                <tr><th>Updated At :</th> <td>{{$user->updated_at}}</td></tr>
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
    $.post("{{route('documentDetails')}}",
    {
      user_id: user_id,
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
