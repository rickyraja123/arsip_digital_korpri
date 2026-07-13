<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Puskesmas')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            min-height:100vh;

            display:flex;
            flex-direction:column;

            background-image:url('{{ asset("images/bghome1.jpeg ") }}');
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
            background-attachment:fixed;
        }

        main{
            flex:1;
        }

        /* Overlay transparan */
        .overlay{
            background:rgba(255,255,255,0.75);
            backdrop-filter:blur(5px);

            border-radius:20px;

            padding:30px;

            box-shadow:
                0 8px 32px rgba(0,0,0,0.15);

            border:1px solid rgba(255,255,255,0.3);
        }

        /* Supaya container tidak terlalu mepet */
        .main-wrapper{
            padding-top:30px;
            padding-bottom:30px;
        }

        /* Table lebih modern */
        .table{
            background:rgba(255,255,255,0.88);
        }

        .table thead{
            background:#1f2329;
            color:white;
        }

        .table thead th{
            border-color:#2f3540;
        }

        .table tbody tr:hover{
            background:rgba(0,0,0,0.03);
            transition:0.2s;
        }

        /* Card transparan */
        .card{
            background:rgba(255,255,255,0.82);
            backdrop-filter:blur(4px);

            border:none;

            box-shadow:
                0 4px 20px rgba(0,0,0,0.08);
        }

        /* Navbar */
        .navbar{
            backdrop-filter:blur(8px);
            background:rgba(255,255,255,0.88) !important;
        }

        /* Footer */
        footer{
            background:rgba(255,255,255,0.88);
            backdrop-filter:blur(5px);
        }

    </style>

</head>

<body>

    {{-- HEADER --}}
    @include('partials.header')

    {{-- CONTENT --}}
    <main class="main-wrapper">

        <div class="container">

            <div class="overlay">

                @yield('content')

            </div>

        </div>

    </main>

    {{-- FOOTER --}}
    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>