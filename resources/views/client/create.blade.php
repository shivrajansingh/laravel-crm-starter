@extends('layouts.app')
@section('template_title')
Add Employee Data 
@endsection
@section('content')

<!-- Start Page Contents -->
<!-- ============================================================== -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                        <div class="card-header">

                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                Create / Upload Client Data
                            </span>

                            <div class="btn-group pull-right btn-group-xs">
                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v fa-fw" aria-hidden="true"></i>
                                    <span class="sr-only">
                                        Show  bulk upload Options
                                    </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                 <a class="dropdown-item" href="#" data-toggle="modal" data-target="#bulk_upload">
                                        <i class="fa fa-fw fa-file" aria-hidden="true"></i>
                                        Upload CSV
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if(Session::has('flash_msg'))
                                <div class="{{Session::get('class')}}">
                                {{Session::get('flash_msg')}}
                                </div>
                            @endif
                                {{Form::open(['url'=>route('store_form')])}}
                                    <div class="form-body">
                                        <div class="row">
                                            <!-- <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" name="subject" class="form-control" placeholder="Subject*" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="description" class="form-control" placeholder="Description">
                                                </div>
                                            </div> -->
                                           

                                          

                                            <!-- extra fields starts from here -->
                                            

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                   
                                                    <select name="Status" class="form-control" required>
                                                    <option value="">Select Status</option>
                                                    <option value="Active"> Active</option>
                                                    <option value="Inactive"> Inactive</option>        <option value="Expired"> Expired</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Salutation" class="form-control" placeholder="Salutation">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="FirstName" class="form-control" placeholder="FirstName">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="LastName" class="form-control" placeholder="LastName">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="Phone" class="form-control" placeholder="Phone">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="number" name="Mobile" class="form-control" placeholder="Mobile">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="email" name="Email" class="form-control" placeholder="Email">
                                                    </div>
                                            </div>

                                            

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="DOB" class="form-control datepicker" placeholder="DOB" >
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="ServiceRegion" class="form-control" placeholder="ServiceRegion">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="PlanStartDate" class="form-control datepicker" placeholder="PlanStartDate">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="PlanEndDate" class="form-control datepicker" placeholder="PlanEndDate">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="NDISNumber" class="form-control" placeholder="NDISNumber">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="ServiceType" class="form-control" placeholder="ServiceType">
                                                    </div>
                                            </div>

                                           

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="MonthlyStatementOptOut" class="form-control" placeholder="MonthlyStatementOptOut">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="AccountFile" class="form-control" placeholder="AccountFile">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="AccountCode" class="form-control" placeholder="AccountCode">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="AllInvoicesAutoApproved" class="form-control" placeholder="AllInvoicesAutoApproved">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="ClientID" class="form-control" placeholder="ClientID">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="ExitOrDeceasedDate" class="form-control datepicker" placeholder="ExitOrDeceasedDate" autocomplete="off">
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="AgreementSignedDate" class="form-control datepicker" placeholder="AgreementSignedDate" autocomplete="off" >
                                                    </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type ="text" name="PlanManagementCurrentRate" class="form-control" placeholder="PlanManagementCurrentRate">
                                                    </div>
                                            </div>



                                            <!-- extra fields ends from here -->


                                            <!-- <div class="col-md-6">
                                                <div class="form-group">
                                                    <a style="color:white" class="btn btn-primary select_file"> Select Files</a>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <ul class="files">
                                                    
                                                    </ul>
                                                    <input type="hidden" id="file_ids" name="file_ids" value="">
                                                </div>
                                            </div> -->
                                            

                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                    <div class="form-group">
                                                    <label>Additional Emails </label>
                                                        <input type ="text" name="AdditionalEmails" class="form-control" placeholder="">
                                                        </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                <label>Notes </label>
                                                    <textarea name="Note" class="form-control" placeholder=""></textarea>
                                                    </div>
                                            </div>

                                        </div>

                                        <h3>Address Details </h3>
                                        <div class ="row">
                                            <div class="col-md-6">
                                                    <div class="form-group">
                                                        <input type ="text" name="Address1" class="form-control" placeholder="Address1">
                                                        </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <input type ="text" name="Address2" class="form-control" placeholder="Address2">
                                                        </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <input type ="text" name="Suburb" class="form-control" placeholder="Suburb">
                                                        </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <input type ="text" name="State" class="form-control" placeholder="State">
                                                        </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <input type ="text" name="Postcode" class="form-control" placeholder="Postcode">
                                                        </div>
                                                </div>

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
 
@include('scripts.forms-script')
@include('modals.client.client_bulk_upload')
@include('files.client_upload')

<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@endsection
 
@section('footer_scripts')

@endsection
