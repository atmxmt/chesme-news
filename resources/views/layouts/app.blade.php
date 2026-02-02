<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ceshme NEWS</title>
    <link rel="stylesheet" href="{{ asset("css/bootstrap.min.css") }}">
    <link rel="stylesheet" href="{{ asset("css/bootstrap.min.css.map") }}">
    <link rel="stylesheet" href="{{ asset("css/bootstrap-icons.min.css") }}">
    <script src="{{ asset("js/bootsrap.bundle.js") }}"></script>
    <script src="{{ asset("js/bootsrap.bundle.min.js.map") }}"></script>
    <style>
        .navbar-brand img {
            height: 60px;
            width: auto;
        }

        .news-card {
            transition: transform 0.1 s;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;

        }

       
        .news-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .news-card:hover {
            transform: translateY(-10px);
            
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
            
        }

       
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>

<body>

    @yield('content')
</body>

</html>