{{-- Tell Blade to use your new master layout --}}
@extends('layouts.app')

{{-- Set the title for this specific page --}}
@section('title', 'main')

{{-- This section will be injected into the @yield('content') slot --}}
@section('content')

    <h1>Dashboard</h1>

    
    <div class="stats-container">
        <div class="stat-card">
            <h2>15</h2>
            <p>Total Applications</p>
        </div>
        <div class="stat-card">
            <h2>3</h2>
            <p>Upcoming Interviews</p>
        </div>
        <div class="stat-card">
            <h2>3</h2>
            <p>Rejected Applications</p>
        </div>
        <div class="stat-card">
            <h2>9</h2>
            <p>Successful Applications</p>
        </div>
    </div>

    <div class="quick-action-buttons">
        <a href="{{ route('applications.index') }}" class="quick-btn btn btn-primary align-middle"><p class="my-1">Add New Application</p></a>
        <button class="quick-btn btn btn-secondary">View Applications</button>
        <button class="quick-btn btn btn-success">Schedule Interview</button>
    </div>
@endsection