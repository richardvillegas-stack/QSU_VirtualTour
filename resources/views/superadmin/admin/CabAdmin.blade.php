@extends('layouts.superadmin')

@section('title', 'Admin Dashboard - Cabarroguis')

@section('content')
<div class="container">
    <h2>Admin Dashboard</h2>
    <p>Welcome, {{ Auth::user()->name }} ({{ Auth::user()->email }})</p>

    <ul>
        <li><a href="{{ route('admin.manage_virtualtour') }}">Manage Virtual Tour Kuula Images</a></li>
        <li><a href="{{ route('admin.view_feedback') }}">View Feedback</a></li>
        <li><a href="{{ route('admin.view_contact') }}">View Contact Info</a></li>
    </ul>
</div>
@endsection
