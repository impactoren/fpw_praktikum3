<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Praktikum 3</title>
    <style>
        body { 
            background: #ffe6f2; 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
        }
        nav { 
            background: #ff99cc; 
            padding: 10px 20px; 
        }
        nav ul { 
            list-style: none; 
            margin: 0; 
            padding: 0; 
            display: flex; 
            gap: 20px; 
        }
        nav ul li a { 
            text-decoration: none; 
            color: #fff; 
            font-weight: bold; 
            transition: color 0.3s;
        }
        nav ul li a:hover { 
            color: #333; 
        }
        .container {
            padding: 30px;
        }
        h1, h2 { 
            color: #cc0066; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #cc0066;
            padding: 8px;
        }
        button {
            background: #ff66b2;
            border: none;
            padding: 6px 12px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
        }
        button:hover {
            background: #e60073;
        }
        input, textarea {
            padding: 5px;
            margin-right: 10px;
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('buku.index') }}">Books</a></li>
            <li><a href="{{ route('games.index') }}">Games</a></li>
            <li><a href="{{ url('/funfacts') }}">Fun Facts</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
