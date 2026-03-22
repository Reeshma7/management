<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
}

/* Centering the Edit Card */
.profile-page {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 60px 20px;
    min-height: 80vh;
    flex: 1;
}

/* Glass Card */
.profile-card {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    width: 100%;
    max-width: 500px;
    padding: 35px 30px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.3);
}

.profile-card h2 {
    color:  rgba(66, 61, 61, 0.7);
    font-weight: 600;
    margin-bottom: 20px;
    font-size: 22px;
}

hr {
    border: 0;
    border-top: 1px solid rgba(255,255,255,0.3);
    margin-bottom: 25px;
}

/* Form Styling */
.info-group {
    margin-bottom: 20px;
}

.info-group label {
    display: block;
    font-weight: 500;
    color:  rgba(66, 61, 61, 0.7);
    font-size: 0.9rem;
    margin-bottom: 6px;
}

.info-group input[type="text"],
.info-group input[type="email"],
.info-group input[type="file"] {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.25);
    color: black;
    box-sizing: border-box;
    transition: 0.3s;
}

.info-group input:focus {
    background: rgba(255,255,255,0.35);
    box-shadow: 0 0 0 2px rgba(255,255,255,0.4);
}

/* Buttons */
.btn-container {
    display: flex;
    gap: 15px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.btn-update {
    flex: 1;
    background-color: #28a745;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease, transform 0.3s ease;
}

.btn-update:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

.btn-cancel {
    display: inline-block;
    margin-left: 10px;
    padding: 10px 20px;
    background: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
    backdrop-filter: blur(10px); /* Glass blur effect */
    color: black;
    text-decoration: none;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: rgba(255, 255, 255, 0.4); /* Brightens on hover */
    transform: translateY(-2px); /* Subtle lift effect */
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}
/* Responsive */
@media (max-width: 768px) {
    .profile-page {
        padding: 20px;
    }
    .profile-card {
        max-width: 100%;
    }
    .btn-container {
        flex-direction: column;
    }
}
/* ==========================================
   MOBILE RESPONSIVE DESIGN
========================================== */

@media (max-width: 768px) {

    .profile-page {
        padding: 25px 15px;
        align-items: flex-start;
        min-height: 100vh;
    }

    .profile-card {
        padding: 25px 20px;
        border-radius: 18px;
    }

    .profile-card h2 {
        font-size: 18px;
        text-align: center;
    }

    .info-group {
        margin-bottom: 18px;
    }

    .info-group label {
        font-size: 13px;
    }

    .info-group input[type="text"],
    .info-group input[type="email"],
    .info-group input[type="file"] {
        padding: 10px;
        font-size: 14px;
    }

    /* Stack buttons vertically */
    .btn-container {
        flex-direction: column;
        gap: 12px;
    }

    .btn-container button,
    .btn-cancel {
        width: 100%;
        text-align: center;
        padding: 12px;
        font-size: 14px;
    }

    /* Disable hover effects on touch devices */
    .profile-card:hover,
    .btn-update:hover,
    .btn-cancel:hover {
        transform: none;
        box-shadow: none;
    }
}


/* EXTRA SMALL DEVICES */
@media (max-width: 480px) {

    .profile-card {
        padding: 20px 15px;
    }

    .profile-card h2 {
        font-size: 16px;
    }

    .info-group input {
        font-size: 13px;
    }

    .btn-container button,
    .btn-cancel {
        font-size: 13px;
        padding: 10px;
    }
}

</style>
@extends('home')

@section('content')
<div class="profile-page">
    <div class="profile-card">
        <h2>Edit Profile Information</h2>
        <hr>
        
        <form action="{{ route('teacher.profile.update') }}" method="POST" enctype="multipart/form-data">
            
            @csrf @method('PUT')
            
            <div class="info-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ session('teacher')->name }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
            </div>

            <div class="info-group" style="margin-top: 15px;">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ session('teacher')->email }}"class="form-control" required style="width: 100%; padding: 8px; margin-top: 5px;">
                @error('email')
        <span style="color: red; font-size: 13px; font-weight: bold; display: block; margin-top: 5px;">
            {{ $message }}
        </span>
    @enderror
            </div>

            <div class="info-group" style="margin-top: 15px;">
                <label>Update Profile Image</label>
                <input type="file" name="image" style="width: 100%; padding: 8px; margin-top: 5px;">
            </div>

            <div class="btn-container" style="margin-top: 25px;">
                <button type="submit" style="background-color: #2ecc71; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">
                    Update Profile
                </button>
                <a href="{{ route('teacher.profile') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection