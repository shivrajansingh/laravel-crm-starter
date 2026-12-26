@extends('layouts.app')
@section('template_title')
Employee Performance Report
@endsection
@section('content')
<!-- Start Page Content -->
<!-- ============================================================== -->
              <div class="card-group">
                    <!-- Column -->
                    <!-- Column -->
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                <table class="table">
                                    <tr>
                                        <th>Key</th>
                                        <th>Value</th>
                                    </tr>
                                    <tr>
                                    <th>Employee name</th>
                                    <td>{{@$data[0]->employee_name}}</td>
                                    </tr>

                                    <tr>
                                    <th>Date of this review</th>
                                    <td>{{@$data[0]->date_of_review}}</td>
                                    </tr>

                                    <tr>
                                    <th>Position</th>
                                    <td>{{@$data[0]->position}}</td>
                                    </tr>

                                    <tr>
                                    <th>Date of last review</th>
                                    <td>{{@$data[0]->date_of_last_review}}</td>
                                    </tr>

                                    <tr>
                                    <th>Has position description been reviewed since last staff review?</th>
                                    <td>{{@$data[0]->has_position_description}}</td>
                                    </tr>

                                    <tr>
                                    <th>Do you carry out all the tasks in your position description and understand these?</th>
                                    <td>{{@$data[0]->do_you_carry_out}}</td>
                                    </tr>

                                    <tr>
                                    <th>Have you experienced any difficulties with other staff, Clients or the duties you undertake?</th>
                                    <td>{{@$data[0]->have_you_experienced}}</td>
                                    </tr>

                                    <tr>
                                    <th>List what you consider to be your primary job responsibilities:</th>
                                    <td>{{@$data[0]->list_what_you_consider}}</td>
                                    </tr>

                                    <tr>
                                    <th>Describe contributions, achievements or improvements made by youIn past 3-6 months.</th>
                                    <td>{{@$data[0]->describe_contributions}}</td>
                                    </tr>

                                    <tr>
                                    <th>Describe any changes or improvements you want to make in your performance.</th>
                                    <td>{{@$data[0]->describe_any_changes}}</td>
                                    </tr>

                                    <tr>
                                    <th>List any coaching, training or development activities you have received?</th>
                                    <td>{{@$data[0]->list_of_coaching}}</td>
                                    </tr>

                                    <tr>
                                    <th>List any training you feel you require in the next 12 months.</th>
                                    <td>{{@$data[0]->list_any_traning}}</td>
                                    </tr>

                                    <tr>
                                    <th>Professional development – where do you see yourself in 3 years?</th>
                                    <td>{{@$data[0]->professional_development}}</td>
                                    </tr>

                                    <tr>
                                    <th>Other comments</th>
                                    <td>{{@$data[0]->other_comments}}</td>
                                    </tr>

                                </table>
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
@endsection