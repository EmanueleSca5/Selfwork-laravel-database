<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Document</title>

    @vite(["resources\js\app.js" , "resources\css\app.css", "resources\css\style.css" , "resources\js\main.js" ])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="body-custom" data-login-url="{{route("login")}}">
    

    {{$slot}}


    <script src="https://kit.fontawesome.com/58ae64b951.js" crossorigin="anonymous"></script>
</body>
</html>