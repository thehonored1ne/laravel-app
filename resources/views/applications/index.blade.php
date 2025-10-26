
@extends('layouts.app')

@section('title', 'main')

@section('content')


<h1>Applications</h1>

<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addApplicationModal">
  Add New Application
</button>

<div class="modal fade" id="addApplicationModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="margin-top: 150px;">
      <div class="modal-header">
        <h5 class="modal-title">Add a New Application</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form action="{{route('applications.store')}}" method="POST">
            @csrf
            @method('post')
            @include('partials.application-form')
            
        </form>

      </div>
    </div>
  </div>
</div>

{{-- table of applications would go here --}}

@endsection