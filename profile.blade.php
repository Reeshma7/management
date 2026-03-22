<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
}

/* Profile Page Container */
.profile-page {
   
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 60px 20px;
    min-height: 100vh;
    box-sizing: border-box;
}

/* Profile Card */
.profile-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    padding: 35px 30px;
    border-radius: 20px;
    width: 100%;
    max-width: 460px;
    text-align: center;
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.3);
}

/* Profile Image */
.profile-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #4CAF50;
    margin-bottom: 15px;
}

/* Name & Department */
.profile-card h2 {
    margin: 10px 0 5px;
    font-size: 22px;
    color: rgba(66, 61, 61, 0.7); 
    font-weight: 600;
}

.dept-tag {
    display: inline-block;
    background: rgba(255,255,255,0.25);
    color: black;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 25px;
}

/* Info Sections */
.info-group {
    text-align: left;
    padding: 15px 0;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.info-group:last-child {
    border-bottom: none;
}

.info-group label {
    display: block;
    font-size: 15px;
    color: rgba(66, 61, 61, 0.7);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 4px;
}

.info-group span {
    display: block;
    font-size: 16px;
    color: black;
    font-weight: 500;
}

/* Buttons */
.btn-container {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.btn {
    flex: 1;
    padding: 12px;
    text-align: center;
    text-decoration: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    transition: 0.3s ease, transform 0.3s ease;
    color: white;
}

.btn-dashboard { background: #2196F3; }
.btn-logout { background: #f44336; }
.btn-edit { background: #3498db; }

.btn:hover {
    transform: translateY(-3px);
    opacity: 0.95;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .profile-page { margin-left: 0; padding: 20px; }
    .profile-card { max-width: 100%; }
    .btn-container { flex-direction: column; }
}
/* ==========================================
   MOBILE RESPONSIVE DESIGN
========================================== */

@media (max-width: 768px) {

    .profile-page {
        padding: 30px 15px;
        align-items: flex-start;
    }

    .profile-card {
        padding: 25px 20px;
        border-radius: 18px;
    }

    .profile-img {
        width: 100px;
        height: 100px;
    }

    .profile-card h2 {
        font-size: 18px;
    }

    .dept-tag {
        font-size: 13px;
        padding: 5px 14px;
        margin-bottom: 20px;
    }

    .info-group {
        padding: 12px 0;
    }

    .info-group label {
        font-size: 12px;
    }

    .info-group span {
        font-size: 14px;
    }

    /* Stack buttons vertically */
    .btn-container {
        flex-direction: column;
        gap: 10px;
    }

    .btn {
        font-size: 14px;
        padding: 10px;
    }

    /* Disable hover lift on touch devices */
    .profile-card:hover,
    .btn:hover {
        transform: none;
        box-shadow: none;
    }
}


/* EXTRA SMALL DEVICES */
@media (max-width: 480px) {

    .profile-card {
        padding: 20px 15px;
    }

    .profile-img {
        width: 85px;
        height: 85px;
    }

    .profile-card h2 {
        font-size: 16px;
    }

    .info-group span {
        font-size: 13px;
    }

    .btn {
        font-size: 13px;
        padding: 9px;
    }
}

</style>
@extends('home')
@section('content')
<div class="profile-page">
<div class="profile-card">
    <img src="{{ asset('uploads/teachers/' . session('teacher')->image) }}" class="profile-img" alt="Profile">
    
    <h2>{{ session('teacher')->name }}</h2>
    <div class="dept-tag">{{ session('teacher')->department }} Department</div>

    <div class="info-group">
        <label>Email Address</label>
        <span>{{ session('teacher')->email }}</span>
    </div>

    <div class="info-group">
        <label>Teacher ID</label>
        <span>#00{{ session('teacher')->id }}</span>
    </div>

    <div class="info-group">
        <label>Designation</label>
        <span>Senior Faculty</span>
    </div>

    <div class="btn-container">
        <a href="/dashboard" class="btn btn-dashboard">Dashboard</a>
        <a href="{{ route('teacher.profile.edit') }}" class="btn btn-edit" style="background-color: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px;">
        Edit Profile
    </a>
        <a href="/logout" class="btn btn-logout">Logout</a>
    </div>
</div>
</div>
@endsection
