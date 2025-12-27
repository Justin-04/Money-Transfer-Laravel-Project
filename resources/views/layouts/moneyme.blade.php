<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Money-Me')</title>

    {{-- Use the same CSS theme as login/signup --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .page-container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
            background: #111;
            padding: 2rem;
            border-radius: 20px;
            border: 1px solid rgba(255,215,0,0.15);
            box-shadow: 0 10px 25px rgba(255,215,0,0.15);
            animation: fadeIn 0.6s ease;
            color: #fff;
        }

        h2, h3, h4, h5 {
            color: #ffea80;
            font-weight: 600;
        }

        table {
            color: #fff;
        }

        .table thead {
            background: linear-gradient(90deg, #ffcc00, #ffb300);
            color: black;
        }

        .btn-gold {
            background: linear-gradient(90deg, #ffcc00, #ffb300);
            color: #000;
            border: none;
        }
        .btn-gold:hover {
            background: linear-gradient(90deg, #ffdb4d, #ffb300);
        }

        .btn-outline-gold {
            border: 1px solid #ffcc00;
            color: #ffcc00;
        }
        .btn-outline-gold:hover {
            background: #ffcc00;
            color: black;
        }
    </style>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body>
    @yield('content')
    <script type="text/javascript">window.$crisp=[];window.CRISP_WEBSITE_ID="7e0bdf3e-dd89-4506-aa20-0bc59a6a6e09";(function(){d=document;s=d.createElement("script");s.src="https://client.crisp.chat/l.js";s.async=1;d.getElementsByTagName("head")[0].appendChild(s);})();</script>
</body>
</html>
