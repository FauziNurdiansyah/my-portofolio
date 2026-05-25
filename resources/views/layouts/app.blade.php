<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Fauzi Nurdiansyah | Backend Developer & Web Developer
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body x-data="navigation()" class="scroll-smooth">

    @yield('content')

</body>

</html>