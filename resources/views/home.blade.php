<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Chris Jefferies | A Web Guy</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Ubuntu+Mono:wght@400;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

        @vite(['resources/scss/utilities.css', 'resources/js/app.js'])
        <!-- @vite(['resources/scss/styles.scss', 'resources/js/app.js']) -->
    </head>
    <body class="page">

        @include('partials.header')

        <div class="container">
            <form class="flush" method="POST" action="{{ route('scoreboard.flush') }}">
                @csrf
                <button type="submit">Flush</button>
            </form>
        </div>

        <section class="skills">
            <h2>Skills</h2>
            <p>The ones you care about if you're sitting in an office, at least.</p>

            <div class="marks">
                @include('partials.skill-marks')
            </div>
        </section>

        <section class="skills">
            <h2>Other skills</h2>
            <p>Because you're wondering which sarcastic comment is the funniest.</p>

            <div class="marks">
                @include('partials.other-skill-marks')
            </div>

        </section>

        <section class="languages">
            <h2>Languages</h2>
            <ul>
                <li>English (Native)</li>
                <li>German</li>
                <li>Latin</li>
                <li>中文 (Mandarin)</li>
                <li>Tagalog</li>
            </ul>
        </section>

        <section class="game-area">

        </section>

        @include('partials.spaceship-attack')


        <script>
            const gameArea = document.querySelector('.game-area');

            const pick = (values) => values[Math.floor(Math.random() * values.length)];

            const starColors = {
                red: { r: ['ff'], g: ['c8', 'd0', 'd8', 'e0'], b: ['a8', 'b0', 'b8', 'c0'] },
                yellow: { r: ['ff'], g: ['f4', 'f8', 'fc'], b: ['c0', 'cc', 'd8', 'e4'] },
                blue: { r: ['b0', 'bc', 'c8'], g: ['d0', 'dc', 'e8', 'f0'], b: ['ff'] },
            };

            const starColor = () => {
                const tint = pick(Object.values(starColors));
                return `#${pick(tint.r)}${pick(tint.g)}${pick(tint.b)}`;
            };

            for (let i = 0; i < 500; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';

                var size = Math.floor(Math.random() * 5) + 'px';
                star.style.width = size;
                star.style.height = size;

                star.style.backgroundColor = starColor();

                gameArea.appendChild(star);
            }

        </script>
    </body>
</html>
