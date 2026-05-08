<?php

/**
 * ТЕСТОВОЕ
+сверстать небольшой лендинг, без фреймворков
+попап с формой с парой полей
+"резинка" = резиновая (fluid) верстка
+окно с градиентом
+адаптирование для малого экрана
+JS обработка событий
 */

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Testing page</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            padding: 0;
            margin: 0;
        }

        :root {
            --main-padding: 10px;
            --max-width: 1200px;
        }

        html {
            font-size: 16px;
        }

        body {
            /* // <weight>: Use a value from 400 to 700 */
            font-family: "Google Sans", sans-serif;
            font-optical-sizing: auto;
            font-weight: 400;
            font-style: normal;
            font-variation-settings:
                "GRAD" 0;

            font-size: 1rem;
        }

        body.no-scroll {
            overflow: hidden;
        }

        input,
        button,
        textarea,
        select {
            font: inherit;
        }

        header {
            background-color: #7abdfe;
        }

        header>.container {
            padding: var(--main-padding);

            display: flex;
            flex-direction: row;
            gap: 1rem;
        }

        #search>* {
            height: 100%;
        }

        main {}

        #container {
            display: flex;
            flex-direction: row;
            align-items: center;
            padding: var(--main-padding);
        }

        .big-image {
            width: 600px;
        }

        .cards {
            display: flex;
            flex-direction: row;
            gap: 1rem;
        }

        .cards .card {
            width: 100%;
            background-color: #e9f1f8;
            border-radius: 20px;
            padding: 1rem;

            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 0.75rem;
        }

        h1 span {
            color: #7abdfe;
        }

        h2 {
            font-size: 1.5rem;
        }

        button,
        input {
            background-color: #e9f1f8;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            border: solid 2px #000;
        }

        button:hover,
        input:hover {
            background-color: #c7d0d7ff;
        }

        .container {
            max-width: var(--max-width);
            margin: auto;
        }

        #join-us-block {
            text-align: center;
            margin: 1rem;
            font-size: 2rem;
        }

        #popup-overlay {
            display: none;
            position: fixed;
            width: 100%;
            height: 100vh;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        #popup-overlay.active {
            display: block;
        }

        #popup-wrapper {
            display: flex;
            flex-direction: column;
            gap: 1rem;

            position: fixed;
            max-width: 24rem;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            border-radius: 8px;
            padding: 2rem;

            box-shadow: 0 0.5rem 1.5rem #333;

            background: linear-gradient(135deg, #667eea, #764ba2);

        }

        footer {
            background-color: #232323;
            color: #FFF;
            padding: var(--main-padding);
            margin-top: 2rem;
        }

        @media (max-width: 480px) {

            header {
                gap: 0.25rem;
                max-height: 4rem;
            }

            #search button {
                display: none;
            }

            #container,
            .cards {
                flex-direction: column;
            }

            .big-image {
                max-width: 100%;
            }

            #popup-wrapper {
                width: 95%;
            }
        }

        /* @media (max-width: 767px) { */
        @media (max-width: 1200px) {
            #container {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <div id="logo">
                <img src="img/e8a1f508-d192-472c-9032-101131716500.webp" alt="Super website" />
            </div>
            <form id="search" action="" method="post" role="search">
                <input type="text" name="" id="" placeholder="Type your request here...">
                <button>Search</button>
            </form>
            <button id="login-button" aria-label="Log in to your account">Login</button>
        </div>
    </header>
    <main>
        <div id="container" class="container">
            <img src="img/ruliff-andrean-J6UltVofGEU-unsplash.png" alt="Some nice image" class="big-image" />
            <div>
                <div>
                    <h1>We are the <span>best team</span> and here is why:</h1>
                    <div class="cards">
                        <div class="card">
                            <h2 class="card-title">First reason</h2>
                            <div class="card-content">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aute officia occaecat lorem qui magna sunt aliqua. Aute est ut consectetur consequat deserunt qui tempor.</div>
                        </div>
                        <div class="card">
                            <h2 class="card-title">Second reason</h2>
                            <div class="card-content">Cillum ut velit ullamco cupidatat lorem amet enim anim est. Tempor sint et nostrud occaecat magna exercitation elit labore ex amet lorem pariatur eiusmod. Elit anim sunt cupidatat eiusmod consequat mollit amet sunt sed aute dolore aliquip proident dolor. Qui commodo laboris ea culpa pariatur ipsum excepteur. Labore ullamco fugiat ipsum ex dolore occaecat irure labore.</div>
                        </div>
                        <div class="card">
                            <h2 class="card-title">Third reason</h2>
                            <div class="card-content">Non qui occaecat officia labore sunt culpa ut sed. Adipiscing ex eiusmod ex dolor ullamco laborum qui. Velit elit ipsum non amet minim anim aute fugiat sint. Dolore velit occaecat laboris ex enim mollit nisi proident dolore incididunt ipsum culpa sint dolore dolore et.</div>
                        </div>
                    </div>
                </div>
                <div id="join-us-block">
                    <button>Join Us!</button>
                </div>
            </div>
        </div>
        <div id="popup-overlay">
            <div id="popup-wrapper">
                <h2>Hi there!</h2>
                <p>Tempor sint et nostrud occaecat magna exercitation elit labore ex amet lorem pariatur</p>
                <div>
                    <button type="button">Join</button>
                    <button type="button" class="popup-close">Close</button>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <div class="container">
            <p>(c) All rights reserved. 2026</p>
        </div>
    </footer>

    <script>
        const joinUsBlockElement = document.getElementById('join-us-block');
        const popupOverlayElement = document.getElementById('popup-overlay');

        const closePopup = function(e) {
            e.preventDefault();
            document.body.classList.remove('no-scroll');
            popupOverlayElement.classList.remove('active');
        }

        joinUsBlockElement.addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.add('no-scroll');
            popupOverlayElement.classList.add('active');
        });

        popupOverlayElement.addEventListener('click', function(e) {
            if (!document.getElementById('popup-wrapper').contains(e.target)) {
                closePopup(e);
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePopup(e);
            }
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('popup-close')) {
                closePopup(e);
            }
        });
    </script>
</body>

</html>