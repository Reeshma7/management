<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
         background: linear-gradient(135deg, #7fbcf5, #764ba2);
        min-height: 100vh;
    }

    .dashboard-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 60px 20px;
        gap: 25px;
    }

    .welcome-text {
        color: white;
        margin-bottom: 20px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .card {
        width: 100%;
        max-width: 420px;
        padding: 25px;
        border-radius: 20px;
        text-align: center;
        text-decoration: none;
        color: white;

        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.25);

        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .card h3 {
        margin: 10px 0 5px;
        font-weight: 600;
    }

    .card p {
        font-size: 14px;
        opacity: 0.85;
    }

    .icon {
        font-size: 42px;
    }

    /* Subtle accent glow */
    .attendance-card:hover {
        box-shadow: 0 0 25px rgba(0, 255, 128, 0.5);
    }

    .report-card:hover {
        box-shadow: 0 0 25px rgba(0, 200, 255, 0.5);
    }

    .logout-card:hover {
        box-shadow: 0 0 25px rgba(255, 80, 80, 0.6);
    }
    /* ==========================================
   MOBILE RESPONSIVE DESIGN
========================================== */

@media (max-width: 768px) {

    .dashboard-container {
        padding: 40px 15px;
        gap: 18px;
    }

    .welcome-text {
        font-size: 18px;
        text-align: center;
        margin-bottom: 15px;
    }

    .card {
        max-width: 100%;
        padding: 20px;
        border-radius: 18px;
    }

    .card h3 {
        font-size: 16px;
    }

    .card p {
        font-size: 13px;
    }

    .icon {
        font-size: 36px;
    }

    /* Reduce hover transform on touch devices */
    .card:hover {
        transform: none;
    }
}


/* EXTRA SMALL DEVICES */
@media (max-width: 480px) {

    .dashboard-container {
        padding: 30px 12px;
    }

    .welcome-text {
        font-size: 16px;
    }

    .card {
        padding: 18px;
    }

    .card h3 {
        font-size: 15px;
    }

    .card p {
        font-size: 12px;
    }

    .icon {
        font-size: 30px;
    }
}

</style>

@extends('home')
@section('content')
<div class="dashboard-container">
    <h2 class="welcome-text">Welcome, {{ session('teacher')->name }}</h2>

    <a href="/attendance" class="card attendance-card">
        <div class="icon">📝</div>
        <h3>Take Attendance</h3>
        <p>Mark today's student status</p>
    </a>


    <a href="/report" class="card report-card">
        <div class="icon">📊</div>
        <h3>View Report</h3>
        <p>Check individual student history</p>
    </a>

    <a href="/logout" class="card logout-card">
        <div class="icon">🚪</div>
        <h3>Logout</h3>
        <p>Exit the system securely</p>
    </a>
    <a href="/admin/login"></a>
</div>
@endsection