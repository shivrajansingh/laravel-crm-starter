@extends('layouts.app')
@section('template_title')
EMPLOYEE PERFORMANCE REVIEW
@endsection
@section('content')
<!-- Start Page Content -->
<!-- ============================================================== -->
<div class="card-group">
    <!-- Column -->
    <!-- Column -->
    <div class="card">
        <div class="card-head"> 

        </div>
        <div class="card-body">
            <p>This review document is to be given to the staff member at least 14 days before the performance review, then completed by the staff member and given back to Management one week prior to the review.</p>
            {{Form::open(['url'=>route('store_performance')])}}
            @if(Session::has('flash_msg'))
            <div class="{{Session::get('class')}}">
            {{Session::get('flash_msg')}}
            </div>
            @endif
            <div class="row">
                <!-- form starts here  -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Employee name </label>
                        <!-- <input type="text" name="employee_name" class="form-control" required> -->
                        <!--<input type="text" name="" class="form-control" required>-->
                        <select name="user_id" class="form-control" required>
                        <option value="">Please Select</option>
                        @foreach($users as $user)
                        <option value="{{$user->id}}" {{($user->id == @$_GET['user']) ? 'selected' : ''}}>{{$user->full_name}}</option>
                        @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Date of this review: </label>
                        <input type="text" name="date_of_review" class="form-control datepicker" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Position </label>
                        <input type="text" name="position" class="form-control" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Date of last review </label>
                        <input type="text" name="date_of_last_review" class="form-control datepicker" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Has position description been reviewed since last staff review? </label>
                        <textarea name="has_position_description" class="form-control"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Do you carry out all the tasks in your position description and understand these? </label>
                        <textarea name="do_you_carry_out" class="form-control"></textarea>
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="form-group">
                        <label>Have you experienced any difficulties with other staff, Clients or the duties you undertake? </label>
                        <textarea name="have_you_experienced" class="form-control"></textarea>
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="form-group">
                        <label>List what you consider to be your primary job responsibilities</label>
                        <textarea  name="list_what_you_consider" class="form-control"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Describe contributions, achievements or improvements made by youIn past 3-6 months </label>
                        <textarea name="describe_contributions" class="form-control"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Describe any changes or improvements you want to make in your performance. </label>
                        <textarea name="describe_any_changes" class="form-control"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>List any coaching, training or development activities you have received? </label>
                        <textarea name="list_of_coaching" class="form-control"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>List any training you feel you require in the next 12 months.</label>
                        <textarea name="list_any_traning" class="form-control"></textarea>
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="form-group">
                        <label>Professional development &ndash; where do you see yourself in 3 years?</label>
                        <textarea name="professional_development" class="form-control"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Other comments </label>
                        <textarea name="other_comments" class="form-control"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <input type="submit" class="btn btn-primary" value="submit">
                </div>

                <!-- forms ends here  -->
            </div>
            {{Form::close()}}
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@endsection

@section('footer_scripts')
@endsection