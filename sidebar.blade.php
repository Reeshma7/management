<a href="{{ url('/attendance?date=' . date('Y-m-d')) }}">Take Attendance</a>
<li class="nav-item">
    <a href="{{ url('/') }}" class="nav-link">
        <i class="fa fa-exchange"></i> Switch Login Type
    </a>
</li>







<style>
    /* Container to center the card on your blue background */
    body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100vh; /* Ensures background covers full screen height */
    background-color: #cfe0fa; /* Professional Light Blue from your image */
    font-family:  sans-serif;
}

.sidebar h2 {
    color: white;
    text-align: center;
    font-size: 24px;
    padding:  10px;
    margin-bottom: 25px;
    border-bottom: 3px solid #2196F3;
     font-family: 'Segoe UI', sans-serif;
    
}
.sidebar {
    height: 100%;
    width: 300px;
    position: fixed;
    z-index: 1;
    top: 0;
    left: 0;
    background-color: #2c3e50; /* Dark professional blue */
    padding-top: 20px;
    transition: 0.3s;
}
.sidebar a {
    padding: 15px 25px;
    text-decoration: none;
    font-size: 16px;
    color: #bdc3c7;
    display: block;
    transition: 0.3s;
}

.sidebar a:hover {
    color: white;
    background-color: #34495e;
}
.profile-container {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px 20px;
}

/* The Main Card */
.profile-card {
    background: #ffffff;
    width: 100%;
    max-width: 450px;
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* Professional depth */
}

/* Profile Image Styling */
.profile-img {
    width: 120px;
    height: 120px;
    border-radius: 50%; /* Makes it a circle */
    object-fit: cover;
    border: 4px solid #4e73df; /* Matching your theme blue */
    margin-bottom: 20px;
    background-color: #f8f9fc;
}

/* Name Title */
.profile-card h2 {
    color: #2c3e50;
    margin-bottom: 25px;
    font-size: 1.8rem;
    font-weight: 700;
}

/* Info Rows */
.info-group {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f1f3f9;
    text-align: left;
}

.info-group:last-of-type {
    border-bottom: none;
}

.info-group label {
    font-weight: 700;
    color: #4e73df; /* Theme Blue */
    font-size: 0.9rem;
    text-transform: uppercase;
}

.info-group span {
    color: #5a5c69;
    font-size: 1rem;
}
.teacher-link {
    color: #4e73df;
    text-decoration: none;
    transition: 0.3s;
}

.teacher-link:hover {
    text-decoration: underline;
    color: #2e59d9;
}

.btn-back {
    background-color: #041070ff;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    display: inline-block;
    margin-top: 20px;
}
</style>

@extends('admindashboard')

@section('admincontent')
<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <img src="{{ asset('uploads/teachers/' . ($teacher->image ?? 'default.png')) }}" class="profile-img">
            <h2>{{ $teacher->name }}</h2>
            <span class="dept-tag">{{ $teacher->department }} Department</span>
        </div>
        
        <div class="info-group">
            <label>Teacher ID:</label>
            <span>#00{{ $teacher->id }}</span>
        </div>
        
        <div class="info-group">
            <label>Email Address:</label>
            <span>{{ $teacher->email }}</span>
        </div>

        <div class="btn-container">
            <a href="{{ route('admin.teachers') }}" class="btn-back">Back to List</a>
        </div>
    </div>
</div>
@endsection




