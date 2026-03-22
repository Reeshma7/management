<style>
    /* ==============================
       GLOBAL & BACKGROUND
    ================================ */
    body {
        margin: 0;
        padding: 0;
        width: 100%;
        min-height: 100vh;
        background: linear-gradient(135deg, #cfe0fa 0%, #a2c2e8 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* ==============================
       SIDEBAR & CONTAINER
    ================================ */
    .sidebar {
        height: 100%;
        width: 260px;
        position: fixed;
        z-index: 1000;
        top: 0;
        left: 0;
        background-color: #2c3e50;
        padding-top: 20px;
        box-shadow: 4px 0 15px rgba(0,0,0,0.1);
    }

    .dashboard-container {
        margin-left: 100px; /* Aligns content next to sidebar */
        padding: 30px;
    }

    /* ==============================
       STAT CARDS (Single Row Fix)
    ================================ */
        .content-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(15px);
        border-radius: 15px;
        padding: 25px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .table-title {
        color: #2c3e50;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .table-subtitle {
        color: #858796;
        font-size: 0.85rem;
        margin-bottom: 25px;
    }

    /* Modern Table Rows */
    .admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px; /* Creates spacing between "row cards" */
    }

    .admin-table th {
        color: #4e73df;
        padding: 10px 15px;
        text-align: left;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .admin-table td {
        padding: 15px;
        background: rgba(255, 255, 255, 0.6);
        color: #5a5c69;
        font-size: 0.9rem;
        vertical-align: middle;
        border-top: 1px solid rgba(255, 255, 255, 0.4);
        border-bottom: 1px solid rgba(255, 255, 255, 0.4);
    }

    /* Corner rounding for the card rows */
    .admin-table tr td:first-child { border-radius: 10px 0 0 10px; border-left: 1px solid rgba(255, 255, 255, 0.4); }
    .admin-table tr td:last-child { border-radius: 0 10px 10px 0; border-right: 1px solid rgba(255, 255, 255, 0.4); }

    .dept-badge {
        background: #eef2ff;
        color: #4338ca;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.7rem;
    }

    .btn-profile {
        background: #4e73df;
        color: white;
        padding: 6px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-profile:hover {
        background: #224abe;
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
    }

    .avatar-circle {
        width: 32px;
        height: 32px;
        background: #4e73df;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-weight: bold;
        font-size: 0.8rem;
    }
    /* ==========================================
   MOBILE RESPONSIVE DESIGN
========================================== */

@media (max-width: 768px) {

    /* Fix content alignment (sidebar space issue) */
    .dashboard-container {
        margin-left: 0;
        padding: 15px;
    }

    .content-card {
        padding: 20px 15px;
        border-radius: 12px;
    }

    .table-title {
        font-size: 1.1rem;
    }

    .table-subtitle {
        font-size: 0.75rem;
        margin-bottom: 15px;
    }

    /* Make table mobile card-style */
    .admin-table thead {
        display: none;
    }

    .admin-table,
    .admin-table tbody,
    .admin-table tr,
    .admin-table td {
        display: block;
        width: 100%;
    }

    .admin-table tr {
        margin-bottom: 15px;
    }

    .admin-table td {
        text-align: left !important;
        border-radius: 10px;
        margin-bottom: 6px;
        padding: 12px;
    }

    .admin-table tr td:first-child,
    .admin-table tr td:last-child {
        border-radius: 10px;
    }

    /* Adjust avatar + name spacing */
    .avatar-circle {
        width: 28px;
        height: 28px;
        font-size: 0.7rem;
        margin-right: 8px;
    }

    .btn-profile {
        display: inline-block;
        width: 100%;
        text-align: center;
        margin-top: 5px;
        padding: 8px;
        font-size: 0.8rem;
    }

    /* Disable hover lift for touch */
    .btn-profile:hover {
        box-shadow: none;
    }
}


/* EXTRA SMALL DEVICES */
@media (max-width: 480px) {

    .dashboard-container {
        padding: 15px 10px;
    }

    .content-card {
        padding: 15px 12px;
    }

    .btn-profile {
        font-size: 0.75rem;
    }

    .dept-badge {
        font-size: 0.65rem;
    }
}

</style>

@extends('admindashboard')

@section('admincontent')
<div class="dashboard-container">
    
    

    <div class="content-card">
        <h3 class="table-title">Teacher Oversight</h3>
        <p class="table-subtitle">Manage your academic staff and monitoring loads.</p>
        
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Teacher Name</th>
                        <th>Email Address</th>
                        <th>Department</th>
                        <th>Students</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                </div>
                                <strong>{{ $teacher->name }}</strong>
                            </div>
                        </td>
                        <td>{{ $teacher->email }}</td>
                        <td><span class="dept-badge">{{ $teacher->department ?? 'N/A' }}</span></td>
                        <td><strong>{{ $teacher->student_count }}</strong></td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.view.teacher', $teacher->id) }}" class="btn-profile">
                                Profile
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection