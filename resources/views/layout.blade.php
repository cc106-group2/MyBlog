<!DOCTYPE html>
<html>

<head>
    <title>User CRUD</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f4f4f4;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }

        .btn-green {
            background: #16a34a;
        }

        .btn-red {
            background: #dc2626;
        }

        .btn-gray {
            background: #6b7280;
        }

        .alert {
            background: #dcfce7;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0 10px;
            box-sizing: border-box;
        }

        label {
            font-weight: bold;
        }

        form.inline {
            display: inline;
        }
    </style>
</head>

<body>
    <h1><a href="{{ route('users.index') }}" style="text-decoration:none; color:black;">User CRUD</a></h1>

    @if(session('success'))
    <div class="alert">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>

</html>