 <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar" data-sidebarbg="skin1">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <!-- User Profile-->
                        <li>
                            <!-- User Profile-->
                            <div class="user-profile dropdown m-t-20">
                                <div class="user-pic">
                                @if(Auth::user()->profile->avatar_status == 1)
                                <img src="{{url('/')}}/{{Auth::user()->profile->avatar}}" alt="users" class="rounded-circle img-fluid" />
                                @else
                                <img src="{{  Gravatar::get(Auth::user()->email) }}" alt="users" class="rounded-circle img-fluid" />
                                @endif
                                    
                                </div>
                                <div class="user-content hide-menu m-t-10">
                                    <h5 class="m-b-10 user-name font-medium"></h5>
                                    <a href="javascript:void(0)" class="btn btn-circle btn-sm m-r-5" id="Userdd" role="button" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <i class="ti-settings"></i>
                                    </a>
                                    <a href="{{url('/')}}/logout" title="Logout" class="btn btn-circle btn-sm">
                                        <i class="ti-power-off"></i>
                                    </a>
                                    <div class="dropdown-menu animated flipInY" aria-labelledby="Userdd">
                                        <a class="dropdown-item" href="{{url('/')}}/profile/{{Auth()->user()->name}}">
                                            <i class="ti-user m-r-5 m-l-5"></i> My Profile</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{url('/')}}/profile/{{Auth()->user()->name}}/edit">
                                            <i class="ti-settings m-r-5 m-l-5"></i> Account Setting</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{url('/')}}/logout">
                                            <i class="fa fa-power-off m-r-5 m-l-5"></i> Logout</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End User Profile-->
                        </li>
                        <!-- User Profile-->
                        @if(hasPermission('user.management'))
                        <li class="nav-small-cap">
                            <i class="mdi mdi-dots-horizontal"></i>
                            <span class="hide-menu">Employees</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{url('/')}}/users" aria-expanded="false">
                                <i class="icon-Add-User"></i>
                                <span class="hide-menu">Employees Management </span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="icon-Pie-Chart"></i>
                                <span class="hide-menu">Performance Review </span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{url('/performance/create')}}" class="sidebar-link">
                                        <i class="icon-Add"></i>
                                        <span class="hide-menu"> Create</span>
                                    </a>
                                </li>
                                @if(hasRole('admin'))
                                <li class="sidebar-item">
                                    <a href="{{url('/performance')}}" class="sidebar-link">
                                        <i class="fa fa-eye"></i>
                                        <span class="hide-menu"> View</span>
                                    </a>
                                </li>
                                @endif
                                
                            </ul>
                        </li>


                         <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="fas fa-cogs"></i>
                                <span class="hide-menu">Employee's Reference  </span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item">
                                    <a href="{{url('/reference/create')}}" class="sidebar-link">
                                        <i class="mdi mdi-email"></i>
                                        <span class="hide-menu"> Create</span>
                                    </a>
                                </li>
                                @if(hasRole('admin'))
                                <li class="sidebar-item">
                                    <a href="{{url('/reference')}}" class="sidebar-link">
                                        <i class="mdi mdi-email-alert"></i>
                                        <span class="hide-menu"> View</span>
                                    </a>
                                </li>
                                @endif
                                
                            </ul>
                        </li>

                        <li class="sidebar-item">
                                    <a href="{{url('/')}}/users/category" class="sidebar-link">
                                        <i class="mdi mdi-email-secure"></i>
                                        <span class="hide-menu"> Category </span>
                                    </a>
                        </li>
                        
                        @endif
                        <li class="nav-small-cap">
                            <i class="mdi mdi-dots-horizontal"></i>
                            <span class="hide-menu">Clients</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link " href="{{url('/clients')}}" aria-expanded="false">
                                <i class="icon-Mailbox-Empty"></i>
                                <span class="hide-menu">Clients </span>
                            </a>
                        </li>

                         @if(hasPermission('user.management'))
                        <li class="sidebar-item">
                                    <a href="{{url('/')}}/clients/category" class="sidebar-link">
                                        <i class="mdi mdi-email-secure"></i>
                                        <span class="hide-menu"> Category </span>
                                    </a>
                        </li>
                        @endif
                        
                        <li class="nav-small-cap">
                            <i class="mdi mdi-dots-horizontal"></i>
                            <span class="hide-menu">Notification</span>
                        </li>


                        <li class="sidebar-item">
                                    <a href="{{url('/')}}/sentinel" class="sidebar-link">
                                        <i class="ti-bell font-20"></i>
                                        <span class="hide-menu"> Sentinel </span>
                                    </a>
                        </li>

                        <li class="sidebar-item">
                                    <a href="{{url('/')}}/sentinel/client-sentinel" class="sidebar-link">
                                        <i class="ti-bell font-20"></i>
                                        <span class="hide-menu">Client Sentinel </span>
                                    </a>
                        </li>

                        

                        @if(hasRole('admin'))
                        <li class="nav-small-cap">
                            <i class="mdi mdi-dots-horizontal"></i>
                            <span class="hide-menu">Roles</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{url('/roles')}}" aria-expanded="false">
                                <i class="mdi mdi-content-paste"></i>
                                <span class="hide-menu">Role Management</span>
                            </a>
                        </li>
                        @endif
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{url('/logout_')}}" aria-expanded="false">
                                <i class="mdi mdi-directions"></i>
                                <span class="hide-menu">Log Out</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->