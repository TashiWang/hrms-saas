@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-breadcrumb title="Dashboard" pagetitle="Home" />

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Welcome, {{ Auth::user()->name }}!</h5>
                    <p class="text-muted">You're logged in to the system.</p>
                </div>
            </div>
        </div>
    </div>
@endsection