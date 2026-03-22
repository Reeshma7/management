<style>
/* ==============================
   PAGE BASE & BACKGROUND
================================ */
body {
    background: linear-gradient(135deg, #cfe0fa 0%, #a2c2e8 100%);
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    min-height: 100vh;
}

/* ==============================
   MAIN CONTENT ALIGNMENT
================================ */
.main-content-wrapper {
    margin-left: 50px; /* Aligns with your fixed sidebar */
    padding: 40px;
    box-sizing: border-box;
    transition: 0.3s;
}

/* ==============================
   HEADER & ACTION BUTTONS
================================ */
.report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.report-header h2 {
    font-size: 26px;
    font-weight: 800;
    color: #2c3e50;
    margin: 0;
}

.action-btns {
    display: flex;
    gap: 12px;
}

.btn-glass {
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.4);
    cursor: pointer;
}

.btn-excel {
    background: rgba(29, 111, 66, 0.9);
    color: white;
}

.btn-print {
    background: rgba(44, 62, 80, 0.9);
    color: white;
}

.btn-glass:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* ==============================
   FILTER GLASS SECTION
================================ */
.filter-glass {
    background: rgba(255, 255, 255, 0.6);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    padding: 25px;
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.07);
}

.filter-glass form {
    display: flex;
    gap: 15px;
    align-items: center;
}

.form-input {
    flex: 1;
    padding: 12px 15px;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.8);
    background: rgba(255, 255, 255, 0.5);
    color: #2c3e50;
    font-weight: 600;
    font-size: 14px;
}

.form-input:focus {
    outline: none;
    background: white;
    border-color: #4e73df;
    box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
}
.alert {
    padding: 12px 20px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: 500;
}

.alert-info { background: #e0f2fe; color: #0369a1; }
.alert-danger { background: #fee2e2; color: #b91c1c; }
.btn-clear {
    color: #e74a3b;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    padding: 0 10px;
}

/* ==============================
   TABLE CARD (Glass Styling)
================================ */
#printableTable {
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 20px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
}

.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px; /* Spacing for the row card effect */
}

.table th {
    color: #4e73df;
    text-transform: uppercase;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.2px;
    padding: 15px;
    text-align: left;
}

.table td {
    background: rgba(255, 255, 255, 0.5);
    padding: 18px 15px;
    color: #34495e;
    font-size: 14px;
    vertical-align: middle;
}

/* Row corner rounding */
.table tr td:first-child { border-radius: 12px 0 0 12px; border-left: 1px solid rgba(255,255,255,0.4); }
.table tr td:last-child { border-radius: 0 12px 12px 0; border-right: 1px solid rgba(255,255,255,0.4); }

.table tr:hover td {
    background: rgba(255, 255, 255, 0.95);
    transform: scale(1.005);
    transition: all 0.2s ease;
}

/* ==============================
   STATUS BADGES
================================ */
.status-tag {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    display: inline-block;
}

.tag-present { background: #d1fae5; color: #065f46; }
.tag-absent { background: #fee2e2; color: #991b1b; }

/* ==============================
   RESPONSIVE
================================ */
@media (max-width: 992px) {
    .main-content-wrapper { margin-left: 0; padding: 20px; }
    .filter-glass form { flex-direction: column; align-items: stretch; }
    .report-header { flex-direction: column; align-items: flex-start; gap: 15px; }
}
</style>

@extends('admindashboard')

@section('admincontent')
<div class="main-content-wrapper">
    
    <div class="report-header">
        <div>
            <h2>Attendance Report</h2>
            <p style="color: #64748b; margin: 5px 0 0 0; font-size: 14px;">View and export student attendance data.</p>
        </div>
        
        <div class="action-btns">
            <a href="{{ route('admin.exportExcel', request()->all()) }}" class="btn-glass btn-excel">
                📊 Download Excel
            </a>
              
            <button type="button" onclick="printReport()" class="btn-glass btn-print">
                🖨️ Print Report
            </button>
        </div>
        
    </div>  
    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

    @if(session('info'))
        <div style="background: #f50c33; color: #faf1f2; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; font-size: 14px; border: 1px solid #bae6fd;">
            <i class="fa fa-info-circle"></i> {{ session('info') }}
        </div>
    @endif

    <div class="filter-glass">
        <form action="{{ url('/admin/index') }}" method="GET">
            <select name="search_teacher" class="form-input" onchange="this.form.submit()">
                <option value="">-- All Teachers --</option>
                @foreach($teachersList as $teacher)
                    <option value="{{ $teacher->id }}" {{ request('search_teacher') == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="filter_date" class="form-input" 
                   value="{{ request('filter_date') }}"
                   max="{{ date('Y-m-d') }}" 
                   onchange="this.form.submit()">

            <a href="{{ url('/admin/index') }}" class="btn-clear">Clear Filters</a>
        </form>
    </div>

    @if($report->isEmpty())
        <div class="filter-glass" style="text-align: center; color: #64748b; padding: 50px;">
            <div style="font-size: 40px; margin-bottom: 10px;">🔍</div>
            <p style="margin: 0; font-weight: 600;">
                {{ !request()->filled('search_teacher') && !request()->filled('filter_date') ? 'Please select a teacher or date to generate a report.' : 'No records found for the selected criteria.' }}
            </p>
        </div>
    @else
        <div id="printableTable">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student Name</th>
                        <th>Department</th>
                        <th>Handled By</th>
                        <th>Attendance Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report as $sr)
                        <tr>
                            <td style="font-weight: 700;">{{ $sr->date }}</td>
                            <td><strong style="color: #2c3e50;">{{ $sr->student_name }}</strong></td>
                            <td><span style="background: #f1f5f9; padding: 4px 8px; border-radius: 6px; font-size: 12px;">{{ $sr->department }}</span></td>
                            <td>{{ $sr->teacher_name }}</td>
                            <td>
                                <span class="status-tag {{ strtolower($sr->status) == 'present' ? 'tag-present' : 'tag-absent' }}">
                                    {{ $sr->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
function printReport() {
    var table = document.querySelector("#printableTable table");
    if (!table) {
        alert("Please generate a report before printing.");
        return;
    }
    var divContents = document.getElementById("printableTable").innerHTML;
    var a = window.open('', '', 'height=800, width=1000');
    a.document.write('<html><head><title>Attendance Report</title>');
    a.document.write('<style>');
    a.document.write('body { font-family: sans-serif; padding: 20px; }');
    a.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    a.document.write('th, td { border: 1px solid #cbd5e1; padding: 12px; text-align: left; font-size: 13px; }');
    a.document.write('th { background-color: #f1f5f9; color: #4e73df; text-transform: uppercase; }');
    a.document.write('h2 { text-align: center; color: #1e293b; }');
    a.document.write('</style></head><body>');
    a.document.write('<h2>Attendance Report</h2>');
    a.document.write(divContents);
    a.document.write('</body></html>');
    a.document.close();
    
    setTimeout(function() {
        a.print();
        a.close();
    }, 500);
}
</script>
@endsection