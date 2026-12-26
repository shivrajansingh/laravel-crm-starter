@extends('layouts.app')
@section('template_title')
Reference Check Form
@endsection
@section('content')
<!-- Start Page Content -->
<!-- ============================================================== -->
<div class="card-group">
    <!-- Column -->
    <!-- Column -->
    <div class="card">
        {{Form::open(['url'=>route('saveReference')])}}
        <div class="card-body">
            @if(Session::has('flash_msg'))
            <div class="{{Session::get('class')}}">
                {{Session::get('flash_msg')}}
            </div>
            @endif
            <div class="row">
                <!-- form starts here  -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label> Name of Applicant  </label>
                        <!-- <input type="text" name="employee_name" class="form-control" required> -->
                        <select id="applicant_name" name="user_id" class="form-control" required>
                            <option value="">Please Select</option>
                            @foreach($users as $user)
                            <option value="{{$user->id}}" {{($user->id == @$_GET['user']) ? 'selected' : ''}}>{{$user->full_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Date : </label>
                        <input type="text" name="date" class="form-control datepicker" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Position Applied For </label>
                        <input id="position" type="text" name="post_applied_for" class="form-control" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Referee’s Name </label>
                        <input id="referee" type="text" name="referees_name" class="form-control" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Company Name </label>
                        <input type="text" name="company_name" class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Position </label>
                        <input type="text" name="position" class="form-control">
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="form-group">
                        <label>Phone </label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
                <!-- forms ends here  -->
            </div>
        </div>

        <div class="card-body">
            <h3> For Office use Only</h3>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Reference Check Conducted By </label>
                        <input type="text" name="reference_check_conducted_by" class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Date </label>
                        <input type="text" name="date2" class="form-control datepicker">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <h4>Introduction</h4>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-10">
                    My name is "<u><b><span id="applicant_name2">___________</span></b></u>" and I’m calling to conduct a reference check for "<u><b><span id="position2">_______</span></b></u>" who is being considered for a position with our organization, Your details have been provided to me by. "<u><b><span id="referee2">________</span></b></u>" as a potential referee. Are you prepared to provide a reference?
                </div>
                <div class="col-md-2">
                    Yes <input type="radio" name="are_you_prepared_to_provide_a_reference" value="Yes">  No : <input type="radio" name="are_you_prepared_to_provide_a_reference" value="No"> 
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-10">
                    The reference check will take approximately 10 minutes to complete. Isthis a good time for you? If not, when is a convenient time for us to continue this conversation?
                </div>
                <div class="col-md-2">
                    <input type="text" name="call_back_proceed" class="form-control">
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-10">
                    Please note that this reference will be used in the overall evaluation of the  applicant and will affect whether they are selected for the job. The information you provide may be given to the candidate if requested. Do I have your permission to proceed?
                </div>
                <div class="col-md-2">
                    Yes <input type="radio" name="permission_to_proceed" value="Yes">  No : <input type="radio" name="permission_to_proceed" value="No"> 
                </div>
            </div>
            <br><br>

            <div class="row">
                <div class="col-md-12">
                    <h4>General questions</h4>
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    How long have you known him/her?
                </div>
                <div class="col-md-4">
                    <input type="text" name="how_long_have_you_known_him" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    What is the nature of your relationship with the applicant?
                </div>
                <div class="col-md-4">
                    <input type="text" name="nature_of_relationship" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    In what capacity is/was the applicant employed by your business?
                </div>
                <div class="col-md-4">
                    <input type="text" name="in_what_capacity_is" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    What were the dates of their employment?
                </div>
                <div class="col-md-4">
                    <input type="text" name="what_were_the_dates_of_their_employment" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    What duties and responsibilities does/did the applicant have?
                </div>
                <div class="col-md-4">
                    <input type="text" name="what_duties_and_responsibilities_does" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    What is/was the applicant's reason for leaving?
                </div>
                <div class="col-md-4">
                    <input type="text" name="what_was_the_applicants_reason_for_leaving" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    How would you describe the applicant's overall work performance?
                </div>
                <div class="col-md-4">
                    <input type="text" name="how_would_you_describe_the_applicants_overall_work_performance" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    What would you say are the applicant's strengths?
                </div>
                <div class="col-md-4">
                    <input type="text" name="what_would_you_say_are_the_applicants_strengths" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    What would you say are the applicant's development areas (e.q. weaknesses)?
                </div>
                <div class="col-md-4">
                    <input type="text" name="what_would_you_say_are_the_applicants_development_area" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    Have you had any concerns with their performance?

                    If yes, when were these issues identified? When were they discussed with the individual? What work are they doing to improve and what progress has been made?

                </div>
                <div class="col-md-4">
                    <input type="text" name="have_you_had_any_concerns_with_their_performance" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    Can you comment on the applicant's:
                    <ul>
                        <li>Reliability</li>
                        <li>Punctuality</li>
                        <li>Attendance</li>
                        <li>Professionalism</li>
                    </ul>

                </div>
                <div class="col-md-4">
                    <input type="text" name="can_you_comment_on_the_applicants" class="form-control">
                </div>
            </div>

            <br>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <h4>In Closing</h4>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-8">
                    Would you re-employ the applicant? Why/why not?
                </div>
                <div class="col-md-4">
                    <input type="text" name="would_you_reemploy_the_applicant" class="form-control">
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-md-8">
                    Do you have any final comments?
                </div>
                <div class="col-md-4">
                    <input type="text" name="do_you_have_any_final_comments" class="form-control">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                </div>
                <div class="col-md-4">
                    <input type="submit" class="btn btn-primary" value="submit">
                </div>
                <div class="col-md-4">
                </div>
            </div>
        </div>
    </div>
    {{Form::close()}}
</div>

<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@endsection

@section('footer_scripts')
<script>
    $(document).ready(function(){
        $("#applicant_name").change(function(){
            val = $('#applicant_name option:selected').text();
            $("#applicant_name2").html(val);
        }); 

        $("#position").keyup(function(){
            val2 = $(this).val();
            $("#position2").html(val2);
        });

        $("#referee").keyup(function(){
            val3 = $(this).val();
            $("#referee2").html(val3);
        });
    });
</script>
@endsection