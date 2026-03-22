
<style>
/* ==============================
   GLOBAL RESET
================================ */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

/* ==============================
   BODY & BASE
================================ */
body {
    background: linear-gradient(135deg, #cfe0fa, #e6f0fc);
    font-family: 'Segoe UI', sans-serif;
    min-height: 100vh;
    overflow-x: hidden;
}

/* ==============================
   SIDEBAR
================================ */
.sidebar {
    height: 100%;
    width: 280px;
    position: fixed;
    top: 0;
    left: 0;
    background-color: #2c3e50;
    padding-top: 20px;
    transition: 0.3s;
    box-shadow: 2px 0 15px rgba(0,0,0,0.2);
    z-index: 100;
}
.sidebar h2 {
    color: white;
    text-align: center;
    font-size: 22px;
    padding: 15px;
    font-family: 'Segoe UI', sans-serif;
}
.sidebar a {
    display: block;
    color: #bdc3c7;
    padding: 15px 25px;
    text-decoration: none;
    font-size: 16px;
    transition: 0.3s;
}
.sidebar a:hover, .sidebar a.active {
    color: white;
    background-color: #34495e;
    font-weight: bold;
}

/* ==============================
   DASHBOARD CONTAINER
================================ */
.dashboard-container {
     /* sidebar width */
    padding: 30px 40px;
}

/* Dashboard Title */
.dashboard-title {
    color: #333;
    font-size: 24px;
    margin-bottom: 30px;
    font-weight: 700;
}

/* ==============================
   STATS GRID (CARDS)
================================ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
    margin-bottom: 35px;
}

.card {
    /* Increased white opacity (0.8) makes it lighter than the background */
    background: rgba(192, 240, 241, 0.85); 
    backdrop-filter: blur(10px);
    border-radius: 12px;
    padding: 20px 15px;
    /* A more spread-out shadow creates a 'lifted' effect */
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

/* Ensure text is dark enough to read on the light background */
.card-label { color: #555; }
.card-value { color: #222; }

/* Keep your colored accents but make the gradients subtler */
.card-students { border-top: 5px solid #4e73df; border-left: none; }
.card-teachers { border-top: 5px solid #1cc88a; border-left: none; }
.card-records { border-top: 5px solid #36b9cc; border-left: none; }
.card-present { border-top: 5px solid #f6c23e; border-left: none; }
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}

/* Card Labels & Values */
.card-label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    margin: 0;
}
.card-value {
    font-size: 2rem;
    font-weight: 700;
    margin-top: 10px;
}

.card:hover {
    transform: translateY(-8px);
    background: rgba(255, 255, 255, 0.95); /* Nearly solid white on hover */
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}
/* ==============================
   CONTENT CARD (CHART / TABLE)
================================ */
.content-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius: 15px;
    padding: 30px 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    margin-bottom: 35px;
    transition: transform 0.3s ease;
}
.content-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}

/* Table inside content card */
.admin-table {
    width: 100%;
    border-collapse: collapse;
}
.admin-table th {
    background-color: rgba(255,255,255,0.2);
    color: #fff;
    padding: 15px;
    text-align: left;
    font-weight: 700;
    text-transform: uppercase;
    border-bottom: 2px solid rgba(255,255,255,0.2);
}
.admin-table td {
    background: rgba(255,255,255,0.1);
    color: #fff;
    padding: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

/* ==============================
   STATUS BADGES
================================ */
.status-badge {
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: bold;
    text-transform: uppercase;
}
.status-present { background-color: #1cc88a; color: white; }
.status-absent { background-color: #e74a3b; color: white; }

/* ==============================
   RESPONSIVE GRID
================================ */
@media (max-width: 992px) {
    .dashboard-container {
        
        padding: 20px;
    }
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    }
    

/* For smaller screens, drop to 2 columns so they don't get too squished */
@media (max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    display: grid;
    /* Force 4 columns so they stay side-by-side */
    grid-template-columns: repeat(4, 1fr); 
    gap: 10px; /* Reduced gap slightly to fit better */
    margin-bottom: 35px;
    width: 100%;

    }
}
}

/* ==============================
   CHART
================================ */
canvas {
    width: 100% !important;
    height: 400px !important;
}
</style>
@extends('admindashboard')
@section('admincontent')
<div class="dashboard-container">
    <h3 class="dashboard-title">Administrator Dashboard</h3>
    
    <div class="stats-grid">
        <div class="card card-students">
            <p class="card-label">STUDENTS</p>
            <h2 class="card-value">{{ $totalStudents }}</h2>
        </div>
        
        <div class="card card-teachers">
            <p class="card-label">TEACHERS</p>
            <h2 class="card-value">{{ $totalTeachers }}</h2>
        </div>
        
        <div class="card card-records">
            <p class="card-label">Absent Today</p>
            <h2 class="card-value">{{ $absentToday }}</h2>
        </div>
        
        <div class="card card-present">
            <p class="card-label">PRESENT TODAY</p>
            <h2 class="card-value">{{ $presentToday }}</h2>
        </div>
    </div>
<div class="content-card">
    <h4>Attendance by Department</h4>
    <div style="width: 100%; height: 400px;">
        <canvas id="deptAttendanceChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('deptAttendanceChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar', // You can change this to 'pie' or 'doughnut'
        data: {
            labels: {!! json_encode($labels) !!}, // Department Names
            datasets: [{
                label: 'Number of Attendances',
                data: {!! json_encode($totals) !!}, // Counts
                backgroundColor: ['#1D6F42', '#333', '#f39c12', '#e74c3c'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>

@endsection