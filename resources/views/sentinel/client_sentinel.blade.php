@extends('layouts.app')
@section('template_title')
Sentinel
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
        Sentinel Actions
    </span>

    <div class="btn-group pull-right btn-group-xs">
        <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-ellipsis-v fa-fw" aria-hidden="true"></i>
            <span class="sr-only">
               Sentinel Actions Menu
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-right">
            @if(hasRole('admin'))
            <a class="dropdown-item" href="#" onclick="deleteClientSentinel()">
                <i class="fa fa-fw fa-group" aria-hidden="true"></i>
               Delete Sentinel
            </a>
            @endif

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
                                <th><input type="checkbox" name="autoId" id="autoId_all"></th>
                                <th>Sent To</th>
                                <th>Client Name</th>
                                <th>Expiring in</th>
                                <th>Alert</th>
                                <th>Data</th>
                                <th>Sent on</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($sentinel as $value)
                                <tr>
                                <th><input type="checkbox" name="autoId[]"  value="{{$value->id}}"></th>
                                <td>{{$value->name}}</td>
                                <td>{{$value->client_name}}</td>
                                <td>{{($value->expiring_in == 0)? 'Expiring Today'  : $value->expiring_in.' day(s)'}}</td>
                                <td>{{$value->alert}}</td>
                                <td>{!!$value->html!!}</td>
                                <td>{{$value->created_at}}</td>
                                </tr>
                                @endforeach
                                </tbody>
                                </table>
                               
                            </div>
                        </div>
                    </div>
              </div>
<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@include('sentinel.script')
@endsection

@section('footer_scripts')
@endsection