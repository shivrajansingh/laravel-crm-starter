@extends('layouts.app')
@section('template_title')
Employee's Reference Data
@endsection
@section('content')
<!-- Start Page Content -->
<!-- ============================================================== -->

<div class="card-group">
    <!-- Column -->
    <!-- Column -->
    <div class="card">

       <div id="content">
            <div class="card-body">
                @if(Session::has('flash_msg'))
                <div class="{{Session::get('class')}}">
                    {{Session::get('flash_msg')}}
                </div>
                @endif
                <h3>Basic</h3>
                <div class="row">
                    <!-- form starts here  -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label> Name of Applicant : {{@$data[0]->name}}  </label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date : {{@$data[0]->date}}</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Position Applied For : {{@$data[0]->post_applied_for}}</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Refereeâ€™s Name : {{@$data[0]->referees_name}}</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Company Name : {{@$data[0]->company_name}}</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Position : {{@$data[0]->position}}</label>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone : {{@$data[0]->phone}}</label>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email Address : {{@$data[0]->email}}</label>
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
                            <label>Reference Check Conducted By :  {{@$data[0]->reference_check_conducted_by}}</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date : {{@$data[0]->date2}}</label>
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
                        My name is "<u><b><span id="applicant_name2"></span>{{@$data[0]->name}}</b></u>" and Iâ€™m calling to conduct a reference check for "<u><b><span id="position2">{{@$data[0]->position}}</span></b></u>" who is being considered for a position with my business, Care World, Your details have been provided to me by. "<u><b><span id="referee2">{{@$data[0]->referees_name}}</span></b></u>" as a potential referee. Are you prepared to provide a reference?
                    </div>
                    <div class="col-md-2">
                            {{@$data[0]->are_you_prepared_to_provide_a_reference}}
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-10">
                        The reference check will take approximately 10 minutes to complete. Isthis a good time for you? If not, when is a convenient time for us to continue this conversation?
                    </div>
                    <div class="col-md-2">
                        {{@$data[0]->call_back_proceed}}
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-10">
                        Please note that this reference will be used in the overall evaluation of the  applicant and will affect whether they are selected for the job. The information you provide may be given to the candidate if requested. Do I have your permission to proceed?
                    </div>
                    <div class="col-md-2">
                        {{@$data[0]->permission_to_proceed}}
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
                        {{@$data[0]->how_long_have_you_known_him}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        What is the nature of your relationship with the applicant?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->nature_of_relationship}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        In what capacity is/was the applicant employed by your business?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->in_what_capacity_is}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        What were the dates of their employment?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->what_were_the_dates_of_their_employment}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        What duties and responsibilities does/did the applicant have?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->what_duties_and_responsibilities_does}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        What is/was the applicant's reason for leaving?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->what_was_the_applicants_reason_for_leaving}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        How would you describe the applicant's overall work performance?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->how_would_you_describe_the_applicants_overall_work_performance}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        What would you say are the applicant's strengths?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->what_would_you_say_are_the_applicants_strengths}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        What would you say are the applicant's development areas (e.q. weaknesses)?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->what_would_you_say_are_the_applicants_development_area}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        Have you had any concerns with their performance?

                        If yes, when were these issues identified? When were they discussed with the individual? What work are they doing to improve and what progress has been made?

                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->have_you_had_any_concerns_with_their_performance}}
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
                        {{@$data[0]->can_you_comment_on_the_applicants}}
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
                        {{@$data[0]->would_you_reemploy_the_applicant}}
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-8">
                        Do you have any final comments?
                    </div>
                    <div class="col-md-4">
                        {{@$data[0]->do_you_have_any_final_comments}}
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-4">
                    </div>
                    <div class="col-md-4">
                        <input id="print" class="btn btn-primary" value="Print">
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>

            </div>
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
  $(document).ready(function(){
    $("#print").click(function(){
        $(this).hide();
      data = $("#content").html();
      var mywindow = window.open('', 'new div', 'height=400,width=600');
      mywindow.document.write('<html><head><title></title>');
      mywindow.document.write("<link rel=\"stylesheet\" href=\"https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css\" type=\"text/css\"  media=\"all\" />");
      mywindow.document.write('</head><style>body {padding-left: 30px;padding-right: 30px;}.pdf-block{width: 100%;} .pdf-block table th {vertical-align: top;font-weight: normal;font-size: 16px !important;width: 33%;} .pdf-block table th:nth-child(2){text-align: center} .pdf-block h3,.pdf-block h2{font-size: 24px; font-weight: normal} .pdf-block p{font-size: 16px;} .text-justify-div{margin:10px 0; text-align: justify} .pdf_footer{margin:10px 0;} .pdf-block p { margin-bottom: 5px; font-weight:normal}</style><body>');
      mywindow.document.write("<center><h3>Employee's Reference Data</h3></center>");
      mywindow.document.write(data);
      mywindow.document.write('</body></html>');
      mywindow.document.close();
      mywindow.focus();
      setTimeout(function(){mywindow.print();},1000);
       $(this).show();
//mywindow.close();
})
  })
</script>
@endsection
