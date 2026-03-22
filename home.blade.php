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
    /* Sidebar - High Contrast Gray Glass */
    .sidebar {
        width: 260px; /* Slightly wider for better presence */
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        padding-top: 30px;
        
        /* 1. Darker Gray Base to separate from the light blue background */
        background: rgba(45, 45, 45, 0.4); 
        
        /* 2. Heavy blur to create a "frost" barrier */
        backdrop-filter: blur(30px) saturate(150%);
        -webkit-backdrop-filter: blur(30px) saturate(150%);
        
        /* 3. Solid separator line */
        border-right: 1.5px solid rgba(255, 255, 255, 0.1);
        
        /* 4. Pronounced Shadow to "lift" the sidebar off the page */
        box-shadow: 10px 0 40px rgba(0, 0, 0, 0.25);
        
        z-index: 1000;
        transition: all 0.4s ease;
    }

    /* Main Content - Give it breathing room */
    .main-content {
        margin-left: 260px; /* Must match sidebar width */
        min-height: 100vh;
        padding: 40px;
        /* Using a subtle overlay so the cards pop more */
        background: rgba(255, 255, 255, 0.1); 
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Links - Cleaner contrast */
    .sidebar a {
        display: block;
        color: rgba(255, 255, 255, 0.8);
        padding: 12px 25px;
        margin: 8px 15px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 0.95rem;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        transform: translateX(5px);
    }

    /* Active Link - Make it "pop" */
    .sidebar a.active {
        background: #46b8da; /* Matches your background blue to create harmony */
        color: white;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(70, 184, 218, 0.4);
    }
    /* Main Content - Flexbox for Centering */
    
    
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
    <h2 style="color:white;">Students Attendance Management</h2>

    <a href="/profile" class="{{ request()->is('profile') ? 'active' : '' }}">Profile</a>

    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>

    <a href="/attendance" class="{{ request()->is('attendance') ? 'active' : '' }}">Attendance</a>

    <a href="/report" class="{{ request()->is('report') ? 'active' : '' }}">Report</a>

    <a href="/logout">Logout</a>
</div>
    <div class="main-content">
        @yield('content') 
    </div>
</body>

</html>