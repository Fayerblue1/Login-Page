<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href=" {{ asset('CSS/TugasStyle.css') }} ">
</head>
<body>
    @include('components.TugasNavbar')
    <div class="container">
        @yield('content')
    </div>
    @include('components.TugasFooter')

    <script src="{{ asset('JS/TugasScript.js') }}"></script>

</body>
</html>