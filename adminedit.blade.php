<style>
    /* ==============================
       PAGE BASE & BACKGROUND
    ================================ */
    body {
        margin: 0;
        padding: 0;
        width: 100%;
        min-height: 100vh;
        background: linear-gradient(135deg, #cfe0fa 0%, #a2c2e8 100%);
        font-family: 'Segoe UI', Roboto, sans-serif;
    }

    /* ==============================
       CENTRALIZED WORKSPACE
    ================================ */
    .edit-page-container {
        margin-left: 50px; /* Aligns with your dashboard sidebar */
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 60px 20px;
        min-height: 100vh;
        box-sizing: border-box;
    }

    /* ==============================
       GLASS FORM CARD
    ================================ */
    .glass-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        padding: 40px;
        border-radius: 24px;
        width: 100%;
        max-width: 500px;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
    }

    .glass-card h3 {
        color: #2c3e50;
        font-weight: 800;
        margin-bottom: 30px;
        text-align: center;
        font-size: 1.6rem;
    }

    /* ==============================
       INPUT STYLING
    ================================ */
    .form-group {
        margin-bottom: 20px;
    }

    label {
        font-weight: 700;
        color: #4e73df;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: block;
    }

    .form-input {
        width: 100%;
        background: rgba(255, 255, 255, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 12px;
        padding: 12px 15px;
        font-size: 1rem;
        color: #34495e;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-input:focus {
        outline: none;
        background: white;
        border-color: #4e73df;
        box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
    }

    /* ==============================
       BUTTONS
    ================================ */
    .action-row {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-update {
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        font-size: 1rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(78, 115, 223, 0.3);
    }

    .btn-cancel {
        text-align: center;
        text-decoration: none;
        color: #858796;
        font-size: 0.9rem;
        font-weight: 600;
        padding: 10px;
        transition: color 0.2s;
    }

    .btn-cancel:hover {
        color: #e74a3b;
    }

    /* Error Styling */
    .error-box {
        background: rgba(231, 74, 59, 0.1);
        border-left: 4px solid #e74a3b;
        color: #e74a3b;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.85rem;
    }

    .error-box ul {
        margin: 0;
        padding-left: 20px;
    }
</style>

@extends('admindashboard')

@section('admincontent')
<div class="edit-page-container">
    <div class="glass-card">
        <form action="{{ route('admin.teacher.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <h3>Edit Faculty Profile</h3>
            
           
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ $teacher->name }}" class="form-input" placeholder="Enter teacher name">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ $teacher->email }}" class="form-input" placeholder="example@college.com">
            </div>
             @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <div class="form-group">
                <label>Academic Department</label>
                <select name="department" class="form-input">
                    <option value="MCA" {{ $teacher->department == 'MCA' ? 'selected' : '' }}>MCA</option>
                    <option value="MBA" {{ $teacher->department == 'MBA' ? 'selected' : '' }}>MBA</option>
                    <option value="CSE" {{ $teacher->department == 'CSE' ? 'selected' : '' }}>CSE</option>
                    <option value="AIDS" {{ $teacher->department == 'AIDS' ? 'selected' : '' }}>AIDS</option>
                </select>
            </div>

            <div class="form-group">
                <label>Profile Photo</label>
                <input type="file" name="image" class="form-input" style="padding: 8px;">
                <small style="color: #858796; font-size: 0.7rem; margin-top: 5px; display: block;">Leave empty to keep current photo.</small>
            </div>
            
            <div class="action-row">
                <button type="submit" class="btn-update">Save Changes</button>
                <a href="{{ url()->previous() }}" class="btn-cancel">Cancel and Return</a>
            </div>
        </form>
    </div>
</div>
@endsection