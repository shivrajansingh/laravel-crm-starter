@extends('layouts.app')

@section('template_title')
Dashboard
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Welcome, {{ Auth::user()->first_name ?: Auth::user()->name }}</h3>
                <p class="text-muted mb-0">Laravel CRM Starter overview</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-subtitle text-muted">Clients</h6>
                <h2 class="mb-2">{{ $stats['clients'] }}</h2>
                <a href="{{ url('/clients') }}" class="card-link">View clients</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-subtitle text-muted">Employees</h6>
                <h2 class="mb-2">{{ $stats['employees'] }}</h2>
                @if(hasPermission('user.management'))
                <a href="{{ url('/users') }}" class="card-link">Manage employees</a>
                @else
                <a href="{{ url('/profile/'.Auth::user()->name.'/edit') }}" class="card-link">Edit profile</a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-subtitle text-muted">Pending reminders</h6>
                <h2 class="mb-2">{{ $stats['reminders'] }}</h2>
                <a href="{{ url('/sentinel') }}" class="card-link">Open sentinel</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-subtitle text-muted">Sent notifications</h6>
                <h2 class="mb-2">{{ $stats['sentinel'] }}</h2>
                <a href="{{ url('/sentinel/client-sentinel') }}" class="card-link">Client sentinel</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Quick links</h5>
                <div class="d-flex flex-wrap">
                    <a href="{{ route('create_client') }}" class="btn btn-outline-primary mr-2 mb-2"><i class="fa fa-user-plus mr-1"></i> New client</a>
                    @if(hasPermission('user.management'))
                    <a href="{{ route('performance.create') }}" class="btn btn-outline-primary mr-2 mb-2"><i class="fa fa-line-chart mr-1"></i> Performance review</a>
                    <a href="{{ route('reference.create') }}" class="btn btn-outline-primary mr-2 mb-2"><i class="fa fa-address-card mr-1"></i> Reference check</a>
                    @endif
                    @if(hasRole('admin'))
                    <a href="{{ url('/users') }}" class="btn btn-outline-primary mr-2 mb-2"><i class="fa fa-users mr-1"></i> Employees</a>
                    <a href="{{ url('/roles') }}" class="btn btn-outline-primary mr-2 mb-2"><i class="fa fa-shield mr-1"></i> Roles</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
