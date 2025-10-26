{{-- Tell Blade to use your new master layout --}}
@extends('layouts.app')

{{-- Set the title for this specific page --}}
@section('title', 'main')

{{-- This section will be injected into the @yield('content') slot --}}
@section('content')

    <h1>Applications</h1>

<!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
    Launch static backdrop modal
    </button>

    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog mt-5">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            ...
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary">Understood</button>
        </div>
        </div>
    </div>
    </div>

    <form action="post">
        <div class="form-group">
            <label for="company_name">Company Name </label>
            <input type="text" name="company_name" placehholder="Company Name">
        </div>
        <div class="form-group"> 
            <label for="job_title">Job Title </label>
            <input type="text" name="job_title" placehholder="Job Title">
        </div>
        <div class="form-group">
            <label for="job description">Job description </label>
            <input type="text" name="job_description" placehholder="Job description">
        </div>
        <div class="form-group">
            <label for="application date">Application date </label>
            <input type="date" name="application_date" placehholder="Application Date">
        </div>
        <div class="form-group">
            <label for="application time">Application time </label>
            <input type="time" name="application_time" placehholder="Application time">
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" placehholder="Location">
        </div>
        <div class="form-group">
            <label for="notes">Notes </label>
            <input type="text" name="notes" placehholder="Notes">
        </div>
    </form>

    <table>
        <tr>
            <th>#</th>
            <th>Company Name</th>
            <th>Job Title</th>
            <th>Job Description</th>
            <th>Application Date</th>
            <th>Application Time</th>
            <th>Location</th>
            <th>Notes</th>
            <th>Status</th>
        </tr>
    </table>
@endsection