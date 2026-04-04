<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Damien Bokma">
    <title>Openingstijden & Locatie - Saffraan & Sahara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main id="main">

        <section class="hero">
            <img src="images/Gemini_Generated_Image_7xafef7xafef7xaf.png" alt="Sfeervol interieur van Saffraan en Sahara in Den Haag">
            <span aria-hidden="true"></span>

            <article>
                <h1>Locaties</h1>
                <p>
                    De restaurants van Saffraan & Sahara zijn door heel Nederland te vinden.
                    Zo geniet u altijd dichtbij van authentieke Arabische smaken, geurige kruiden
                    en warme gastvrijheid. Hieronder vindt u onze vestigingen.
                </p>
                <a href="reserveren.php" class="btn">Reserveer een tafel</a>
            </article>
        </section>

        <section id="locatie">
            <section id="locatie-grid">
                <article>
                    <h2>Restaurant Den Haag</h2>

                    <section>
                        <p>📍 Herengracht 6, 2511 EH Den Haag</p>
                        <p>📞 +31 6 12345678</p>
                        <p>✉ info@saffraansahara.nl</p>
                    </section>

                    <h2>Openingstijden</h2>

                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Dag</th>
                                <th scope="col">Tijden</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Maandag - Donderdag</td>
                                <td><time>16:00 - 22:00</time></td>
                            </tr>
                            <tr>
                                <td>Vrijdag - Zaterdag</td>
                                <td><time>12:00 - 22:30</time></td>
                            </tr>
                            <tr>
                                <td>Zondag</td>
                                <td><time>12:00 - 22:00</time></td>
                            </tr>
                        </tbody>
                    </table>

                    <a href="reserveren.php" class="btn" style="margin-top: 1.5rem;">Reserveer een tafel</a>
                </article>
            </section>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="lib/app.js"></script>
</body>
</html>