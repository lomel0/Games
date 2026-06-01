<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games Catalog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f4f4;
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        .header{
            background:#c40000;
            color:white;
            padding:15px 0;
        }

        .header a{
            color:white;
            text-decoration:none;
            margin-left:15px;
            font-weight:bold;
        }

        .main-content{
            flex:1;
            background:white;
            margin-top:30px;
            margin-bottom:30px;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        .footer{
            background:#c40000;
            color:white;
            text-align:center;
            padding:20px;
        }

        .btn-red{
            background:#c40000;
            color:white;
            border:none;
        }

        .btn-red:hover{
            background:#990000;
            color:white;
        }

    </style>
</head>
<body>

<header class="header">
    <div class="container d-flex justify-content-between align-items-center">

        <h2 class="m-0">GAMES</h2>

        <div>

            <a href="{{ route('products.index') }}">
                Games
            </a>

            <a href="{{ route('categories.index') }}">
                Categories
            </a>

            @auth

                <span class="ms-3">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="d-inline">

                    @csrf

                    <button type="submit"
                            class="btn btn-light btn-sm ms-2">
                        Logout
                    </button>

                </form>

            @else

                <a href="{{ route('login') }}">
                    Login
                </a>

                <a href="{{ route('register') }}">
                    Register
                </a>

            @endauth

        </div>

    </div>
</header>

<div class="container">
    <div class="main-content">

        @yield('content')

    </div>
</div>

<footer class="footer">
    Final Project
</footer>

</body>
</html>
