<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Damien Bokma">
    <title>Openingstijden & Locatie - Saffraan & Sahara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="lib/app.js" defer></script>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main id="main">
        <section id="locatie">
            <h1>Openingstijden & Locatie</h1>

            <section id="locatie-grid">
                <article>
                    <h2>Restaurant Den Haag</h2>
                    <address>
                        <p>📍 Herengracht 6, 2511 EH Den Haag</p>
                        <p>📞 <a>+31 6 12345678</a></p>
                        <p>✉ <a>info@saffraansahara.nl</a></p>
                    </address>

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
                                <td><time>16:00-22:00</time></td>
                            </tr>
                            <tr>
                                <td>Vrijdag - Zaterdag</td>
                                <td><time>12:00-22:30</time></td>
                            </tr>
                            <tr>
                                <td>Zondag</td>
                                <td><time>12:00-22:00</time></td>
                            </tr>
                        </tbody>
                    </table>

                    <a href="reserveren.php" class="btn" style="margin-top: 1.5rem;">Reserveer een tafel</a>
                </article>

                <aside>
                    <img src="images/manager.png" alt="Buitenkant van Saffraan en Sahara aan de Herengracht in Den Haag"/>
                </aside>
            </section>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>