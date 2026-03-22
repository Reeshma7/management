<style>
/* ==============================
   PAGE BASE & LAYOUT
================================ */
body {
    margin: 0;
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

/* Container Centering */
.attendance-container {
    width: 95%;
    max-width: 1000px;
    margin: 40px auto;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    padding: 40px;
    border-radius: 25px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
}

/* Header Styling */
h2 { 
    color: black; 
    text-align: center; 
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 30px;
    letter-spacing: 1px;
}

/* Date Selector Row */
.date-selector-card {
    background: rgba(255, 255, 255, 0.2);
    padding: 15px;
    border-radius: 15px;
    display: inline-block;
    margin-bottom: 30px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.date-selector-card label {
    color: white;
    margin-right: 10px;
    font-weight: 600;
}

.date-input {
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    outline: none;
    font-weight: 600;
    color: #4e73df;
}

/* Search & Bulk Action Bar */
.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.search-box {
    flex: 1;
    min-width: 250px;
    padding: 12px 20px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    background: rgba(255, 255, 255, 0.9);
    outline: none;
    font-size: 14px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.bulk-mark {
    background: rgba(255, 255, 255, 0.9);
    padding: 8px 15px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
}

.bulk-mark select {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 5px;
    font-weight: 600;
}

/* Table Card Styling */
table { 
    width: 100%; 
    border-collapse: separate; 
    border-spacing: 0 10px; 
}

th { 
    color: rgba(14, 13, 13, 0.9); 
    text-transform: uppercase; 
    font-size: 12px; 
    letter-spacing: 1px;
    padding: 10px 20px;
    text-align: left;
}

td { 
    background: rgba(255, 255, 255, 0.15); 
    padding: 15px 20px;
    color: black;
    transition: 0.3s;
}

/* Floating Row Effect */
tr td:first-child { border-radius: 15px 0 0 15px; }
tr td:last-child { border-radius: 0 15px 15px 0; }

tr:hover td {
    background: rgba(255, 255, 255, 0.25);
    transform: scale(1.01);
}

/* Radio Button Styling */
.status-options {
    display: flex;
    gap: 20px;
}

.radio-group, .radio-absent {
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.radio-group input { accent-color: #2ecc71; width: 18px; height: 18px; }
.radio-absent input { accent-color: #e74c3c; width: 18px; height: 18px; }

/* Student Details */
.student-name { font-size: 16px; font-weight: 700; }
.student-dept { font-size: 12px; color: rgba(65, 60, 60, 0.7); }

/* Submit Button */
.submit-btn {
    width: 100%;
    padding: 18px;
    background: linear-gradient(to right, #2ecc71, #27ae60);
    color: white;
    border: none;
    border-radius: 15px;
    font-size: 18px;
    font-weight: 800;
    text-transform: uppercase;
    cursor: pointer;
    box-shadow: 0 10px 20px rgba(46, 204, 113, 0.3);
    margin-top: 30px;
    transition: 0.3s;
}

.submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(46, 204, 113, 0.4);
}

/* Loader Overlay */
#loading-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
   
    
    z-index: 9999;
}

.loader-card {
    position: absolute;
    top: 50%; left: 100%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 30px 50px;
    border-radius: 20px;
    text-align: center;
}

@media (max-width: 768px) {
    .main-content { padding: 15px; }
    .action-bar { flex-direction: column; align-items: stretch; }
}
/* ==========================================
   MOBILE RESPONSIVE DESIGN
========================================== */
@media (max-width: 768px) {

    body {
        padding: 10px;
    }

    .attendance-container {
        width: 100%;
        padding: 20px;
        margin: 20px auto;
        border-radius: 18px;
    }

    h2 {
        font-size: 1.5rem;
        margin-bottom: 20px;
    }

    /* Action Bar stacked */
    .action-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }

    .search-box {
        width: 100%;
        font-size: 13px;
        padding: 10px 15px;
    }

    .bulk-mark {
        width: 100%;
        justify-content: space-between;
        font-size: 13px;
    }

    /* Make table mobile friendly */
    table {
        border-spacing: 0 15px;
    }

    thead {
        display: none; /* Hide header on mobile */
    }

    tbody tr {
        display: block;
        margin-bottom: 15px;
    }

    tbody td {
        display: block;
        width: 100%;
        border-radius: 15px;
        margin-bottom: 5px;
        padding: 12px 15px;
    }

    /* Student Info */
    .student-name {
        font-size: 15px;
    }

    .student-dept {
        font-size: 11px;
    }

    /* Attendance Status stacked */
    .status-options {
        flex-direction: column;
        gap: 10px;
        margin-top: 8px;
    }

    .radio-group,
    .radio-absent {
        font-size: 14px;
    }

    .radio-group input,
    .radio-absent input {
        width: 16px;
        height: 16px;
    }

    /* Submit Button */
    .submit-btn {
        font-size: 16px;
        padding: 14px;
    }

    /* Date selector */
    .date-selector-card {
        width: 100%;
        text-align: center;
        display: block;
    }

    .date-input {
        width: 100%;
        margin-top: 10px;
    }

    /* Fix loader center */
    .loader-card {
        left: 50%;
    }
}


/* EXTRA SMALL DEVICES */
@media (max-width: 480px) {

    h2 {
        font-size: 1.3rem;
    }

    .attendance-container {
        padding: 15px;
    }

    .student-name {
        font-size: 14px;
    }

    .student-dept {
        font-size: 10px;
    }

    .submit-btn {
        font-size: 14px;
    }
}
/</style>

@extends('home')

@section('content')
<div class="attendance-container">
    <h2>Take Attendance</h2>

    <div style="text-align: center;">
        <form method="GET" action="/attendance" class="date-selector-card">
            <label><b>Target Date:</b></label>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" max="{{date('Y-m-d')}}" class="date-input" required>
        </form>
    </div>

    <form action="/attendance" method="POST" id="attendanceForm">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">

        <div class="action-bar">
            <input type="text" id="searchStudent" class="search-box" placeholder="🔍 Search student by name...">
            
           
            <div class="bulk-mark">
                <strong>Bulk Mark:</strong>
                <select id="bulk_attendance" {{ $isMarked ? 'disabled' : '' }}>
                    <option value="">-- Choose --</option>
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>
                </select>
            </div>
             @if($isMarked)
                <button type="button" id="editToggle" class="bulk-mark" style="background: #fdfcfa; color: black; border: none; cursor: pointer; padding: 10px 20px;">
                    🔓 Edit Attendance
                </button>
            @endif

        </div>

        <table>
            <thead>
                <tr>
                    <th>Student Information</th>
                    <th>Attendance Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>
                        <div class="student-name">{{ $student->name }}</div>
                        <div class="student-dept">Department: {{ $student->teacher_dept }}</div>
                    </td>
                    <td>
                        <div class="status-options">
                            <label class="radio-group">
                                <input type="radio" name="status[{{ $student->id }}]" value="Present" 
                                    {{ isset($existingAttendance[$student->id]) ? ($existingAttendance[$student->id] == 'Present' ? 'checked' : '') : 'checked' }} 
                                    {{ $isMarked ? 'disabled' : '' }} required> Present
                            </label>
                            <label class="radio-absent">
                                <input type="radio" name="status[{{ $student->id }}]" value="Absent" 
                                    {{ (isset($existingAttendance[$student->id]) && $existingAttendance[$student->id] == 'Absent') ? 'checked' : '' }} 
                                    {{ $isMarked ? 'disabled' : '' }}> Absent
                            </label>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="submit-btn" id="submitBtn" style="{{ $isMarked ? 'display:none;' : '' }}">
            ✅ Submit Attendance
        </button>
    </form>
</div>

<div id="loading-overlay">
    <div class="loader-card">
        <img src="https://i.gifer.com/ZKZg.gif" style="width: 50px; margin-bottom: 10px;">
        <div style="font-weight: 700; color: #333;">Processing...</div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const editBtn = document.getElementById("editToggle");
    const bulkSelect = document.getElementById("bulk_attendance");
    const radioButtons = document.querySelectorAll('input[type="radio"]');
    const submitBtn = document.getElementById("submitBtn");
    const searchInput = document.getElementById("searchStudent");
    const loader = document.getElementById('loading-overlay');

    // 1. Edit Unlock Logic
    if (editBtn) {
        editBtn.addEventListener("click", function () {
            radioButtons.forEach(radio => radio.disabled = false);
            bulkSelect.disabled = false;
            submitBtn.style.display = 'block';
            this.style.display = 'none'; // Hide edit button once clicked
        });
    }

    // 2. Student Search Logic (Existing functionality)
    searchInput.addEventListener("keyup", function () {
        let search = this.value.toLowerCase();
        document.querySelectorAll("tbody tr").forEach(row => {
            let name = row.querySelector(".student-name").innerText.toLowerCase();
            row.style.display = name.includes(search) ? "" : "none";
        });
    });

    // 3. Bulk Mark Logic (Existing functionality)
    bulkSelect.addEventListener('change', function() {
        const selectedStatus = this.value;
        if (selectedStatus) {
            document.querySelectorAll(`input[type="radio"][value="${selectedStatus}"]`).forEach(radio => {
                radio.checked = true;
            });
        }
    });

    // 4. Form Submission Loader
    document.getElementById('attendanceForm').addEventListener('submit', function() {
        loader.style.display = 'block';
    });
});
</script>
@endsection