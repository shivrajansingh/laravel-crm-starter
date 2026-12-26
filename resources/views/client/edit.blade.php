@extends('layouts.app')
@section('template_title')
Add Employee Data 
@endsection
@section('content')
<!-- Start Page Content -->
<!-- ============================================================== -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Edit Form Data</h4>
                                @if(Session::has('flash_msg'))
                                <div class="{{Session::get('class')}}">
                                {{Session::get('flash_msg')}}
                                </div>
                                @endif
                                {{Form::open(['url'=>route('update_client')])}}
                                <input type="hidden" name="id" value="{{$form_data[0]->id}}">
                                    <div class="form-body">
                                        <div class="row">
                                           
                                           <!-- extra fields starts from here -->
                                           <div class="col-md-6">
                                                <div class="form-group">
                                                    <select name="Status" class="form-control">
                                                    <option value="">Select Status</option>
                                                    <option value="Active" {{(@$form_data[0]->Status == 'Active') ? 'selected' : ''}}> Active</option>
                                                    <option value="Inactive" {{(@$form_data[0]->Status == 'Inactive') ? 'selected' : ''}}> Inactive</option>        <option value="Expired" {{(@$form_data[0]->Status == 'Expired') ? 'selected' : ''}}> Expired</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Salutation" class="form-control" value="{{@$form_data[0]->Salutation}}" placeholder="Salutation">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <input type ="text" name="FirstName" class="form-control" value="{{@$form_data[0]->FirstName}}" placeholder="FirstName">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="LastName" class="form-control" value="{{@$form_data[0]->LastName}}" placeholder="LastName">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Phone" class="form-control" value="{{@$form_data[0]->Phone}}" placeholder="Phone">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="number" name="Mobile" class="form-control" value="{{@$form_data[0]->Mobile}}" placeholder="Mobile">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="email" name="Email" class="form-control" value="{{@$form_data[0]->Email}}" placeholder="Email">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="email" name="AdditionalEmails" class="form-control" value="{{@$form_data[0]->AdditionalEmails}}" placeholder="AdditionalEmails">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="DOB" class="form-control datepicker dob" placeholder="DOB" value="{{@$form_data[0]->DOB}}" autocomplete="off">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="ServiceRegion" class="form-control" value="{{@$form_data[0]->ServiceRegion}}" placeholder="ServiceRegion">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="PlanStartDate" class="form-control datepicker PlanStartDate" placeholder="PlanStartDate" value="{{@$form_data[0]->PlanStartDate}}" autocomplete="off"> 
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="PlanEndDate" class="form-control datepicker PlanEndDate" placeholder="PlanEndDate" value="{{@$form_data[0]->PlanEndDate}}" autocomplete="off">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="NDISNumber" class="form-control" value="{{@$form_data[0]->NDISNumber}}" placeholder="NDISNumber">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="ServiceType" class="form-control" value="{{@$form_data[0]->ServiceType}}" placeholder="ServiceType">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Note" class="form-control" value="{{@$form_data[0]->Note}}" placeholder="Note">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Address1" class="form-control" value="{{@$form_data[0]->Address1}}" placeholder="Address1">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Address2" class="form-control" value="{{@$form_data[0]->Address2}}" placeholder="Address2">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Suburb" class="form-control" value="{{@$form_data[0]->Suburb}}" placeholder="Suburb">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="State" class="form-control" value="{{@$form_data[0]->State}}" placeholder="State">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Postcode" class="form-control" value="{{@$form_data[0]->Postcode}}" placeholder="Postcode">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="MonthlyStatementOptOut" class="form-control" value="{{@$form_data[0]->MonthlyStatementOptOut}}" placeholder="MonthlyStatementOptOut">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="AccountFile" class="form-control" value="{{@$form_data[0]->AccountFile}}" placeholder="AccountFile">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="AccountCode" class="form-control" value="{{@$form_data[0]->AccountCode}}" placeholder="AccountCode">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="AllInvoicesAutoApproved" class="form-control" value="{{@$form_data[0]->AllInvoicesAutoApproved}}" placeholder="AllInvoicesAutoApproved">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="ClientID" class="form-control" value="{{@$form_data[0]->ClientID}}" placeholder="ClientID">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="ExitOrDeceasedDate" class="form-control datepicker ExitOrDeceasedDate" value="{{@$form_data[0]->ExitOrDeceasedDate}}" placeholder="ExitOrDeceasedDate" autocomplete="off">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="AgreementSignedDate"  class="form-control datepicker AgreementSignedDate" value="{{@$form_data[0]->AgreementSignedDate}}" placeholder="AgreementSignedDate" autocomplete="off">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="PlanManagementCurrentRate" id="PlanManagementCurrentRate" class="form-control" value="{{@$form_data[0]->PlanManagementCurrentRate}}" placeholder="PlanManagementCurrentRate">
                                                    </div>
                                            </div>

                                            <!-- extra fields ends from here -->

                                           


                                           
                                            

                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-info">Submit</button>
                                            <button type="reset" class="btn btn-dark">Reset</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
@include('files.upload')
@include('scripts.forms-script')
<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@endsection

@section('footer_scripts')
<script>
$(document).ready(function(){
    $( ".dob" ).val( "{{@$form_data[0]->DOB}}");
    // $( ".selector" ).datepicker( "setDate", 15);
    // $( ".selector" ).datepicker( "setDate", 15);
    // $( ".selector" ).datepicker( "setDate", 15);
    // $( ".selector" ).datepicker( "setDate", 15);
})
</script>
@endsection
