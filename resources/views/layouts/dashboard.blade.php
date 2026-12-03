<!-- content for dashboard page where overview of the website will be shown -->
{{-- the @extends means you dont have to code a navbar on every page --}}
@extends('layouts.app')


@section('title', __("Dashboard"))

@section('content')
    <div class="container">
        <p>Welcome to the Dashboard page.</p>
        <p>Shows a summary of website and graphs will be shown here</p>
    </div>
@endsection