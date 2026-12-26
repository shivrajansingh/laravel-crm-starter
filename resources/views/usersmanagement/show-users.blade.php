@extends('layouts.app')

@section('template_title')
    {!! trans('usersmanagement.showing-all-users') !!}
@endsection

@section('template_linked_css')
    @if(config('usersmanagement.enabledDatatablesJs'))
        <link rel="stylesheet" type="text/css" href="{{ config('usersmanagement.datatablesCssCDN') }}">
    @endif
    <style type="text/css" media="screen">
        .users-table {
            border: 0;
        }
        .users-table tr td:first-child {
            padding-left: 15px;
        }
        .users-table tr td:last-child {
            padding-right: 15px;
        }
        .users-table.table-responsive,
        .users-table.table-responsive table {
            margin-bottom: 0;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">

                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {!! trans('usersmanagement.showing-all-users') !!}
                            </span>

                            <div class="btn-group pull-right btn-group-xs">
                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v fa-fw" aria-hidden="true"></i>
                                    <span class="sr-only">
                                        {!! trans('usersmanagement.users-menu-alt') !!}
                                    </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @if($create)
                                    <a class="dropdown-item" href="{{url('/')}}/users/create">
                                        <i class="fa fa-fw fa-user-plus" aria-hidden="true"></i>
                                        {!! trans('usersmanagement.buttons.create-new') !!}
                                    </a>
                                    @endif
                                    @if(hasRole('admin'))
                                    <a class="dropdown-item" href="{{url('/')}}/users/deleted">
                                        <i class="fa fa-fw fa-group" aria-hidden="true"></i>
                                        {!! trans('usersmanagement.show-deleted-users') !!}
                                    </a>
                                    @endif
                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#bulk_upload">
                                        <i class="fa fa-fw fa-group" aria-hidden="true"></i>
                                        Bulk Upload
                                    </a>
                                    <a class="dropdown-item" href="{{url('/')}}/users?status=ACTIVE">
                                        <i class="fa fa-fw fa-users" aria-hidden="true"></i>
                                        Active Users
                                    </a>
                                    <a class="dropdown-item" href="{{url('/')}}/users?status=INACTIVE">
                                        <i class="fa fa-fw fa-users" aria-hidden="true"></i>
                                        Inactive Users
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        @if(config('usersmanagement.enableSearchUsers'))
                            @include('partials.search-users-form')
                        @endif
                       
                        @if(Session::has('flash_msg'))
                                <div class="{{Session::get('class')}}">
                                  @php $msgs = Session::get('flash_msg')  @endphp
                                  @if(is_array($msgs))
                                  <ul>
                                  @foreach($msgs as $error)
                                  <li>{{$error}}</li>
                                  @endforeach
                                  </ul>
                                  @else
                                  {{$msgs}}
                                  @endif
                                </div>
                        @endif

                           
                        <div class="table-responsive users-table">
                            <table class="table table-striped table-sm data-table" id="form_data">
                                <caption id="user_count">
                                    {{ trans_choice('usersmanagement.users-table.caption', 1, ['userscount' => $users->count()]) }}
                                </caption>
                                <thead class="thead">
                                    <tr>
                                        <th>S.N</th>
                                       <th class="hidden-xs">Name </th>
                                        <th class="hidden-xs">{!! trans('usersmanagement.users-table.email') !!}</th>
                                        <th>{!! trans('usersmanagement.users-table.role') !!}</th>
                                        <th>Status</th>
                                        <th>{!! trans('usersmanagement.users-table.actions') !!}</th>
                                        <th class="no-search no-sort"></th>
                                        <th class="no-search no-sort"></th>
                                        <th class="no-search no-sort"></th>
                                    </tr>
                                </thead>
                                <tbody id="users_table">
                                    <?php $i =0; ?>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{++$i}}</td>
                                           <td class="hidden-xs">{{$user->first_name}} {{$user->last_name}}</td>
                                            <td class="hidden-xs"><a href="mailto:{{ $user->email }}" title="email {{ $user->email }}">{{ $user->email }}</a></td>
                                            
                                            <td>
                                                @foreach ($user->roles as $user_role)
                                                    @if ($user_role->name == 'User')
                                                        @php $badgeClass = 'primary' @endphp
                                                    @elseif ($user_role->name == 'Admin')
                                                        @php $badgeClass = 'warning' @endphp
                                                    @elseif ($user_role->name == 'Unverified')
                                                        @php $badgeClass = 'danger' @endphp
                                                    @else
                                                        @php $badgeClass = 'default' @endphp
                                                    @endif
                                                    <span class="badge badge-{{$badgeClass}}">{{ $user_role->name }}</span>
                                                @endforeach
                                            </td>
                                            <td>
                                               
                                                <a href="javascript:void(0)" onclick="changeStatus('{{$user->id}}', '{{$user->status}}')" id="status_{{$user->id}}">{{$user->status}}</a>
                                                
                                            </td>
                                            <td>
                                                @if($delete)
                                                {!! Form::open(array('url' => 'users/' . $user->id, 'class' => '', 'data-toggle' => 'tooltip', 'title' => 'Delete')) !!}
                                                    {!! Form::hidden('_method', 'DELETE') !!}
                                                    {!! Form::button('<i class="fa fa-trash"></i>', array('class' => 'btn btn-danger btn-sm','type' => 'button', 'style' =>'width: 100%;' ,'data-toggle' => 'modal', 'data-target' => '#confirmDelete', 'data-title' => 'Delete User', 'data-message' => 'Are you sure you want to delete this user ?')) !!}
                                                {!! Form::close() !!}
                                                @endif
                                            </td>
                                            <td>
                                                <a class="btn btn-sm btn-success btn-block" href="{{ URL::to('users/' . $user->id) }}" data-toggle="tooltip" title="Show">
                                                <i class="fa fa-eye"></i>
                                                </a>
                                            </td>
                                            <td>
                                                @if($edit)
                                                <a class="btn btn-sm btn-info btn-block" href="{{ URL::to('users/' . $user->id . '/edit') }}" data-toggle="tooltip" title="Edit">
                                                <i class="fa fa-edit"></i>
                                                </a>
                                                @endif
                                            </td>
                                             <td>
                                                <a class="btn btn-sm btn-warning btn-block uploadDocs" href="javascript:void(0)" title="Upload Documents" data-id="{{$user->id}}">
                                                <i class="fa fa-upload" aria-hidden="true"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tbody id="search_results"></tbody>
                                @if(config('usersmanagement.enableSearchUsers'))
                                    <tbody id="search_results"></tbody>
                                @endif

                            </table>

                            @if(config('usersmanagement.enablePagination'))
                                {{ $users->links() }}
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('modals.modal-delete')
    @include('modals.modal-upload_docs')
    @include('modals.user_bulk_upload')
   
   
@endsection

@section('footer_scripts')
    @if ((count($users) > config('usersmanagement.datatablesJsStartCount')) && config('usersmanagement.enabledDatatablesJs'))
        @include('scripts.datatables')
    @endif
    @include('scripts.delete-modal-script')
    @include('scripts.save-modal-script')
    @if(config('usersmanagement.tooltipsEnabled'))
        @include('scripts.tooltips')
    @endif
    @if(config('usersmanagement.enableSearchUsers'))
        @include('scripts.search-users')
    @endif
    <script>
        $(document).ready(function(){
          $(".uploadDocs").click(function(){
            id = $(this).attr('data-id');
            $(".user_id").val(id); 
            $("#uploadDocs").modal('toggle');
          })
        });

        function changeStatus(user_id, status)
        {          

                $.confirm({
                title: 'Please Confirm!',
                content: 'Are you sure you want to change the status!',
                buttons: {
                confirm: function () {
                    $.post("{{route('changeStatus')}}",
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
@endsection
