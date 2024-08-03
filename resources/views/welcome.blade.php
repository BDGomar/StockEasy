<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>EasyStock</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <!-- Styles -->
        <style>
            /* ! tailwindcss v3.2.4 | MIT License | https://tailwindcss.com */
            body, html {
            height: 100%;
            margin: 0;
            background: linear-gradient(to right, rgb(55, 174, 243),white, rgb(224, 186, 49));

        }

        .center-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 70%;

        }

        #bLogo h1 {
            font-size: 10em; /* Ajustez selon vos besoins */
            color:rgb(214, 124, 13)
        }
        #bLogo{
            margin-left: -3%;
        }
        #stock{
            color: black;
        }
        #bouton{
            width: 350px;
            height: 100px;
            border-radius: 20px;
            border-color: black;
            font-size: 2em;

            margin-left: 38%;
            cursor: pointer;
            animation: blink 1s infinite;
            outline: none;
            background-color: yellow;
        }
        @keyframes blink {
            0% {
                opacity: 1;
                }
            50% {
                opacity: 0.5;
            }
             100% {
                opacity: 1;
            }
        }

        </style>
    </head>
    <body class="antialiased">


            <div class="center-container">
                <div id="bLogo">
                    <h1 id="logo">Easy<span id="stock">Stock</span></h1>
                </div>
            </div>
            <button id="bouton" onclick="window.location.href='{{ url('/login') }}'">
                <i class="fa-solid fa-power-off"></i><br>
               <h7>Star</h7>
            </button>
    </body>
</html>
