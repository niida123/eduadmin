<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Export — EduAdmin</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0f172a;
            background: #fff;
            font-size: 12px;
        }

        .header {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            color: white;
            padding: 24px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .header-left .title { font-size: 20px; font-weight: 800; letter-spacing: -.5px; }
        .header-left .sub   { font-size: 11px; opacity: .75; margin-top: 2px; }
        .header-right { text-align: right; font-size: 11px; opacity: .85; }

        .stats-row {
            display: flex; gap: 12px; padding: 0 32px 20px;
        }

        .stat-box {
            flex: 1; background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 10px; padding: 12px; text-align: center;
        }

        .stat-box .val { font-size: 20px; font-weight: 800; color: #4f46e5; }
        .stat-box .lbl { font-size: 10px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; margin-top: 2px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 32px;
            width: calc(100% - 64px);
        }

        thead th {
            background: #0f172a;
            color: #fff;
            padding: 8px 10px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            text-align: left;
        }

        tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) { background: #f8fafc; }

        .badge {
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-active    { background: #dcfce7; color: #166534; }
        .badge-inactive  { background: #f1f5f9; color: #475569; }
        .badge-graduated { background: #ede9fe; color: #5b21b6; }
        .badge-suspended { background: #fee2e2; color: #991b1b; }

        .footer {
            margin-top: 24px; padding: 16px 32px;
            border-top: 1px solid #e2e8f0;
            display: flex; justify-content: space-between;
            font-size: 10px; color: #94a3b8;
        }

        .print-btn {
            position: fixed; top: 16px; right: 16px;
            background: #4f46e5; color: #fff;
            border: none; padding: 10px 20px;
            border-radius: 8px; font-size: 13px;
            font-weight: 600; cursor: pointer;
        }

        @media print {
            .print-btn { display: none; }
            body { font-size: 11px; }
        }
    </style>
</head>
<body>
<button class="print-btn" onclick="window.print()">🖨 Print / Save PDF</button>

<div class="header">
    <div class="header-left">
        <div class="title">EduAdmin — Student Report</div>
        <div class="sub">Complete student directory export</div>
    </div>
    <div class="header-right">
        Generated: {{ now()->format('F d, Y') }}<br>
        Total: {{ $students->count() }} students
    </div>
</div>

<div class="stats-row">
    <div class="stat-box">
        <div class="val">{{ $students->count() }}</div>
        <div class="lbl">Total</div>
    </div>
    <div class="stat-box">
        <div class="val">{{ $students->where('gender','male')->count() }}</div>
        <div class="lbl">Male</div>
    </div>
    <div class="stat-box">
        <div class="val">{{ $students->where('gender','female')->count() }}</div>
        <div class="lbl">Female</div>
    </div>
    <div class="stat-box">
        <div class="val">{{ $students->where('status','active')->count() }}</div>
        <div class="lbl">Active</div>
    </div>
    <div class="stat-box">
        <div class="val">{{ $students->where('status','graduated')->count() }}</div>
        <div class="lbl">Graduated</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Student ID</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Date of Birth</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Admission</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $i => $student)
        <tr>
            <td style="color:#94a3b8;">{{ $i + 1 }}</td>
            <td style="font-family:monospace;color:#4f46e5;">{{ $student->student_id }}</td>
            <td style="font-weight:600;">{{ $student->full_name }}</td>
            <td style="text-transform:capitalize;">{{ $student->gender }}</td>
            <td>{{ $student->date_of_birth->format('M d, Y') }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone_number }}</td>
            <td>{{ $student->admission_date->format('M d, Y') }}</td>
            <td>
                <span class="badge badge-{{ $student->status }}">{{ ucfirst($student->status) }}</span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <span>EduAdmin Student Management System</span>
    <span>Confidential — For internal use only</span>
    <span>Page 1</span>
</div>
</body>
</html>