<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'freeserif', sans-serif;
            direction: rtl;
            text-align: right;
        }
        header {
            text-align: center;
            border-bottom: 2px solid #800000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #800000;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>قائمة طاقم التمريض</h1>
        <p>تاريخ التقرير: {{ date('Y/m/d') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>م</th>
                <th>الاسم</th>
                <th>رقم الهاتف</th>
                <th>البريد الإلكتروني</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nurses as $nurse)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $nurse->name }}</td>
                <td>{{ $nurse->phone_number }}</td>
                <td>{{ $nurse->email }}</td>
                <td>{{ $nurse->is_active == 1 ? 'نشط' : 'غير نشط' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
