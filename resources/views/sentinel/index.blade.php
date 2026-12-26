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
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#sentinel_setting">
                <i class="fa fa-fw fa-group" aria-hidden="true"></i>
                Sentinel Settings
            </a>

            <a class="dropdown-item" href="#" onclick="deleteSentinel()">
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
                            <div class="row">
                                <table class="table" id="form_data">
                                <thead>
                                <tr>
                                <th><input type="checkbox" name="autoId" id="autoId_all"></th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Alert</th>
                                <th>Date Created</th>
                                <th>Date Updated</th>
                                <th>Alert Repeats</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($sentinel as $value)
                                <tr>
                                <th><input type="checkbox" name="autoId[]"  value="{{$value->id}}"></th>
                                <td>{{$value->name}}</td>
                                <td>{{$value->type}}</td>
                                <td>{{$value->alert}}</td>
                                <td>{{$value->created_at}}</td>
                                <td>{{$value->updated_at}}</td>
                                <td>{{$value->alert_repeat}}</td>
                                </tr>
                                @endforeach
                                </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
              </div>


<!-- modal starts here     -->
<div class="modal fade" id="sentinel_setting" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Sentinel Settings </h4>
        </div>
       
        {{Form::open(['url'=>route('saveSetting')])}}
        <div class="modal-body">
          <div class="row">
                @foreach($category as $cat)
                <div class="col-md-4">
                {{$cat->name}} 
                </div>
                <div class="col-md-4">
                    <input type="hidden" name="reminder_{{$cat->id}}" value="0">
                    <input type="checkbox" name="reminder_{{$cat->id}}" value="1" {{($cat->reminder == '1') ? 'checked' : ''}}>
                </div>
                <div class="col-md-4">
                    <select name="frequency_{{$cat->id}}" class="form-control">
                    <option value="">Set Frequency</option>
                    <!-- <option value="15min">Every 15 Min</option> -->
                    <option value="daily" {{($cat->frequency == 'daily') ? 'selected' : ''}}>Daily</option>
                    <option value="weekly" {{($cat->frequency == 'weekly') ? 'selected' : ''}}>Weekly</option>
                    <option value="monthly" {{($cat->frequency == 'monthly') ? 'selected' : ''}}>Monthly</option>
                    <option value="oneoff" {{($cat->frequency == 'oneoff') ? 'selected' : ''}}>One Off</option>
                    </select>
                </div>
                @endforeach
          </div>
          <p style="color:red">Note: Reminder will start before 30 days of expiry date mention in document</p>
        <input type="submit" name="submit" class="btn btn-primary" value="Submit">
        </div>
        
        {{Form::close()}}

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
  
</div>

<!-- modal ends here  -->
<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@include('sentinel.script')
@endsection

@section('footer_scripts')
@endsection