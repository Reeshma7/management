<!DOCTYPE html>
<html>
<head>
    <title>Attendance System</title>
       <style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        /* Your requested gradient background */
        background: linear-gradient(135deg, #858383 0%, #a8e6f1 30%, #46b8da 70%, #2094b3 100%) no-repeat center center fixed !important;
        min-height: 100vh;
    }

    /* Sidebar - Added z-index to stay visible */
    .sidebar {
        width: 260px; /* Slightly wider for better presence */
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        padding-top: 30px;
        
        /* 1. Darker Gray Base: Distinguishes from the light blue background */
        background: rgba(40, 40, 40, 0.35); 
        
        /* 2. Enhanced Blur & Saturation for a "thick" glass feel */
        backdrop-filter: blur(25px) saturate(120%);
        -webkit-backdrop-filter: blur(25px) saturate(120%);
        
        /* 3. The "Light Edge": Creates a sharp border highlight */
        border-right: 1px solid rgba(255, 255, 255, 0.15);
        
        /* 4. Deep Shadow: Creates physical separation from main-content */
        box-shadow: 8px 0 35px rgba(0, 0, 0, 0.3);
        
        z-index: 1000;
        transition: all 0.3s ease-in-out;
    }

    /* Main Content - Pushed further to prevent overlap */
    .main-content {
        margin-left: 260px; 
        min-height: 100vh;
        padding: 40px;
        display: flex;         
        justify-content: center; 
        align-items: center;     
        box-sizing: border-box;
    }

    /* Sidebar Links - Improved Visibility */
    .sidebar a {
        display: block;
        color: rgba(255, 255, 255, 0.85); /* Off-white for readability */
        padding: 14px 22px;
        margin: 10px 15px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 0.95rem;
        transition: 0.3s;
        border: 1px solid transparent;
    }

    .sidebar a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        transform: translateX(8px); /* Subtle slide effect */
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Active State - Matches your background's blue for harmony */
    .sidebar a.active {
        background: rgba(70, 184, 218, 0.4); 
        color: #ffffff;
        border-left: 5px solid #ffffff;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    /* Ensure child cards within main-content are visible */
    .main-content > div {
        width: 100%;
        max-width: 900px; /* Limits card width for better appearance */
    }

    /* Keep your existing Sidebar link styles below */
    .sidebar h2 { color: white; text-align: center; font-size: 18px; padding: 10px; margin-bottom: 30px; }
    .sidebar a { display: block; color: white; padding: 15px 20px; margin: 5px 10px; border-radius: 12px; text-decoration: none; transition: 0.3s; }
    .sidebar a:hover { background: rgba(255,255,255,0.2); transform: translateX(5px); }
    .sidebar a.active { background: rgba(255,255,255,0.3); border-left: 5px solid white; font-weight: bold; }
</style>
</head>
<body>
   
    <div class="sidebar">
    <h2 style="color:white">Students Attendance Management</h2>

    <a href="/admindash" class="{{ request()->is('admindash') ? 'active' : '' }}">Dashboard</a>

    <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.index') ? 'active' : '' }}">Report</a>

    <a href="{{ route('admin.teachers') }}" class="{{ request()->routeIs('admin.teachers') ? 'active' : '' }}">Teachers List</a>

    <a href="/logout">Logout</a>
</div>

    <div class="main-content">
        @yield('admincontent') 
    </div>
</body>
</html>