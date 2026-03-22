<style>
/* ==============================
   1. GLOBAL & BACKGROUND SETTINGS 
================================ */
body {
    margin: 0 !important;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffffff 0%, #a8e6f1 30%, #46b8da 70%, #2094b3 100%) no-repeat center center fixed !important;
    background-size: cover !important;
    min-height: 100vh !important;
}

/* Clear out any inherited backgrounds */
.main-content, .content-wrapper, main { background: transparent !important; }

/* ==============================
   2. REPORT CONTAINER
================================ */
.report-container {
    width: 95%;
    max-width: 1000px;
    margin: 40px auto !important;
    background: rgba(255, 255, 255, 0.12); /* Ultra-thin glass */
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    padding: 40px;
    border-radius: 25px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
}

.report-container h2 {
    color: white;
    text-align: center;
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 30px;
    letter-spacing: 1px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.2);
    padding-bottom: 15px;
}

/* ==============================
   3. TOP ACTION BAR
================================ */
.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.btn-group {
    display: flex;
    gap: 10px;
}

.btn-custom {
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

.btn-excel { background: #1D6F42; color: white; }
.btn-print { background: #333; color: white; }
.btn-custom:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }

/* ==============================
   4. FILTER SECTION
================================ */
.filter-card {
    background: rgba(255, 255, 255, 0.25);
    padding: 20px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin-bottom: 30px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.filter-card label { color: #00334e; font-weight: 700; font-size: 15px; }

.date-input {
    padding: 10px 15px;
    border-radius: 10px;
    border: none;
    background: white;
    color: #46b8da;
    font-weight: 700;
}

.btn-filter { background: #28a745; color: white; }
.btn-clear { background: rgba(255,255,255,0.5); color: #333; }

/* ==============================
   5. TABLE & CARDS
================================ */
#printableTable table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
}

#printableTable th {
    color: rgba(90, 85, 85, 0.9);
    text-transform: uppercase;
    font-size: 18px;
    letter-spacing: 1.5px;
    padding: 10px 20px;
    text-align: left;
}

#printableTable td {
    padding: 18px 20px;
    background: rgba(255, 255, 255, 0.15); /* Glass row */
    color: black;
    font-weight: 500;
}

/* Floating card effect for rows */
#printableTable tr td:first-child { border-radius: 15px 0 0 15px; }
#printableTable tr td:last-child { border-radius: 0 15px 15px 0; }

#printableTable tr:hover td {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.01);
    transition: 0.2s ease;
}

/* ==============================
   6. STATUS BADGES
================================ */
.status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    display: inline-block;
}

.present { background: #d1fae5; color: #065f46; box-shadow: 0 0 10px rgba(6, 95, 70, 0.2); }
.absent { background: #fee2e2; color: #991b1b; box-shadow: 0 0 10px rgba(153, 27, 27, 0.2); }
/* ==========================================
   MOBILE RESPONSIVE DESIGN
========================================== */

@media (max-width: 768px) {

    .report-container {
        width: 100%;
        padding: 25px 15px;
        margin: 20px auto !important;
        border-radius: 18px;
    }

    .report-container h2 {
        font-size: 1.5rem;
        margin-bottom: 20px;
    }

    /* Stack action bar */
    .action-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }

    .btn-group {
        flex-direction: column;
        width: 100%;
    }

    .btn-custom {
        width: 100%;
        justify-content: center;
        font-size: 13px;
        padding: 10px;
    }

    /* Filter section stacked */
    .filter-card {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        padding: 15px;
    }

    .date-input {
        width: 100%;
    }

    /* Make table card-style on mobile */
    #printableTable table {
        border-spacing: 0 15px;
    }

    #printableTable thead {
        display: none; /* Hide table header */
    }

    #printableTable tbody tr {
        display: block;
        margin-bottom: 15px;
    }

    #printableTable tbody td {
        display: block;
        width: 100%;
        border-radius: 12px;
        margin-bottom: 6px;
        padding: 12px 15px;
    }

    #printableTable tbody td strong {
        font-size: 15px;
    }

    .status-badge {
        font-size: 10px;
        padding: 5px 12px;
    }

    /* Disable hover transform on touch */
    #printableTable tr:hover td,
    .btn-custom:hover {
        transform: none;
        box-shadow: none;
    }
}


/* EXTRA SMALL DEVICES */
@media (max-width: 480px) {

    .report-container {
        padding: 20px 12px;
    }

    .report-container h2 {
        font-size: 1.3rem;
    }

    .btn-custom {
        font-size: 12px;
    }

    .status-badge {
        font-size: 9px;
    }
}


</style>

@extends('home')

@section('content')
<div class="report-container">
    <h2>Attendance History</h2>

    <div class="action-bar">
        <div class="session-info">
            @if(session('info'))
                <span style="background: white; color: #46b8da; padding: 8px 15px; border-radius: 10px; font-weight: 600;">
                    <i class="fa fa-info-circle"></i> {{ session('info') }}
                </span>
            @endif
        </div>
        
        <div class="btn-group">
            <a href="{{ url('/export-teachers-excel') }}?filter_date={{ request('filter_date') }}" class="btn-custom btn-excel">
                📊 Download Excel
            </a>
            <button type="button" onclick="printReport()" class="btn-custom btn-print">
                🖨️ Print Report
            </button>
        </div>
    </div>

    <form action="{{ url('/report') }}" method="GET" class="filter-card">
        <label>Select Date:</label>
        <input type="date" name="filter_date" class="date-input" value="{{ request('filter_date') }}" max="{{date('Y-m-d')}}">
        <button type="submit" class="btn-custom btn-filter">Filter Report</button>
        <a href="{{ url('/report') }}" class="btn-custom btn-clear">Clear</a>
    </form>

    @if(request()->filled('filter_date'))
        @if($report->isNotEmpty())
            <div id="printableTable">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Student Name</th>
                            <th>Department</th>
                            <th>Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report as $sr)
                        <tr>
                            <td style="font-weight: 700; opacity: 0.8;">{{ $sr->date }}</td>
                            <td><strong style="font-size: 1.1rem;">{{ $sr->student_name }}</strong></td>
                            <td><span style="background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 6px;">{{ $sr->department }}</span></td>
                            <td>
                                <span class="status-badge {{ strtolower($sr->status) == 'present' ? 'present' : 'absent' }}">
                                    {{ $sr->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; color: white; padding: 40px;">
                <p style="font-size: 1.2rem;">No records found for the selected date.</p>
            </div>
        @endif
    @else
        <div style="text-align: center; padding: 40px; color: white;">
            <div style="font-size: 40px; margin-bottom: 10px;">📅</div>
            <p style="font-weight: 600;">Please select a date to generate the history report.</p>
        </div>
    @endif
</div>

<script>
// Sunday Validation
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.querySelector('input[type="date"]');
    dateInput.addEventListener('input', function(e) {
        const day = new Date(this.value).getUTCDay();
        if (day === 0) {
            alert('Sundays have no attendance records. Please select a working day.');
            this.value = '';
        }
    });
});

// Professional Print Function
function printReport() {
    var divContents = document.getElementById("printableTable").innerHTML;
    var a = window.open('', '', 'height=800, width=1000');
    a.document.write('<html><head><title>Attendance Report</title>');
    a.document.write('<style>');
    a.document.write('body { font-family: sans-serif; padding: 40px; }');
    a.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    a.document.write('th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }');
    a.document.write('th { background-color: #f8f9fc; color: #4e73df; text-transform: uppercase; font-size: 12px; }');
    a.document.write('h2 { text-align: center; color: #333; }');
    a.document.write('</style></head><body>');
    a.document.write('<h2>Attendance Report</h2>');
    a.document.write(divContents);
    a.document.write('</body></html>');
    a.document.close();
    setTimeout(function() { a.print(); a.close(); }, 500);
}
</script>
@endsection