<style>
    /* ==============================
       PAGE BASE & BACKGROUND
    ================================ */
    body {
        margin: 0;
        padding: 0;
        width: 100%;
        min-height: 100vh;
        background: linear-gradient(135deg, #cfe0fa 0%, #a2c2e8 100%);
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    /* ==============================
       CENTRALIZED WORKSPACE
    ================================ */
    .profile-page {
        /* Accounting for your 280px sidebar gap */
        margin-left: 50px; 
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 60px 20px;
        min-height: 100vh;
        box-sizing: border-box;
    }

    /* ==============================
       THE GLASS PROFILE CARD
    ================================ */
    .profile-card {
        background: rgba(255, 255, 255, 0.8); /* Highlighted lighter background */
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        padding: 45px 35px;
        border-radius: 24px;
        width: 100%;
        max-width: 450px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-8px);
    }

    /* ==============================
       AVATAR & HEADER
    ================================ */
    .profile-img-wrapper {
        position: relative;
        margin-bottom: 25px;
    }

    .profile-img {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .profile-card h2 {
        margin: 0;
        font-size: 26px;
        color: #2c3e50;
        font-weight: 800;
    }

    .dept-tag {
        display: inline-block;
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: white;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        margin: 12px 0 30px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ==============================
       INFO SECTIONS (Individual Cards)
    ================================ */
    .info-list {
        width: 100%;
    }

    .info-item {
        text-align: left;
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.5); /* Layered glass effect */
        margin-bottom: 12px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .info-item label {
        display: block;
        font-size: 11px;
        color: #4e73df;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 3px;
    }

    .info-item span {
        display: block;
        font-size: 15px;
        color: #34495e;
        font-weight: 600;
    }

    /* ==============================
       ACTION BUTTONS
    ================================ */
    .btn-row {
        display: flex;
        gap: 15px;
        margin-top: 35px;
    }

    .btn {
        flex: 1;
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
        text-align: center;
    }

    .btn-back {
        background: transparent;
        color: #4e73df;
        border: 2px solid #4e73df;
    }

    .btn-back:hover {
        background: #f1f4ff;
    }

    .btn-edit {
        background: #4e73df;
        color: white;
        border: 2px solid #4e73df;
    }

    .btn-edit:hover {
        background: #2e59d9;
        box-shadow: 0 8px 15px rgba(78, 115, 223, 0.3);
    }

    /* ==============================
       MOBILE RESPONSIVENESS
    ================================ */
    @media (max-width: 992px) {
        .profile-page {
            margin-left: 0;
            padding: 30px 15px;
        }
        .profile-card {
            max-width: 100%;
        }
    }
</style>

@extends('admindashboard')

@section('admincontent')
<div class="profile-page">
    <div class="profile-card">
        <div class="profile-img-wrapper">
            <img src="{{ asset('uploads/teachers/' . ($teacher->image ?? 'default.png')) }}" 
                 alt="Teacher Image" 
                 class="profile-img">    
        </div>
        
        <h2>{{ $teacher->name }}</h2>
        <div class="dept-tag">{{ $teacher->department }} Department</div>

        <div class="info-list">
            <div class="info-item">
                <label>Email Address</label>
                <span>{{ $teacher->email }}</span>
            </div>

            <div class="info-item">
                <label>Staff Identification</label>
                <span>#00{{ $teacher->id }}</span>
            </div>

            <div class="info-item">
                <label>Status</label>
                <span> Senior Faculty</span>
            </div>
        </div>

        <div class="btn-row">
            <a href="{{ route('admin.teachers') }}" class="btn btn-back">Back to List</a>
            <a href="{{ route('admin.teacher.edit', $teacher->id) }}" class="btn btn-edit">Edit Profile</a>
        </div>
    </div>
</div>
@endsection