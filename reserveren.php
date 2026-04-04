<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Damien Bokma">
    <title>Reserveren - Saffraan & Sahara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main id="main">
        <section id="reserveren">

            <h1>Reserveren</h1>

            <form action="#" method="post" novalidate>
                <fieldset>
                    <legend>Contactgegevens</legend>
                    
                    <p class="veld">
                        <label for="naam">Naam *</label>
                        <input type="text" id="naam" name="naam" required autocomplete="name" placeholder="Uw volledige naam">
                    </p>

                    <p class="veld">
                        <label for="telefoon">Telefoonnummer *</label>
                        <input type="tel" id="telefoon" name="telefoon" required autocomplete="tel" placeholder="+31 6 12345678">
                    </p>

                    <p class="veld">
                        <label for="email">E-mailadres *</label>
                        <input type="email" id="email" name="email" required autocomplete="email" placeholder="u@voorbeeld.nl">
                    </p>
                </fieldset>

                <fieldset>
                    <legend>Reservering</legend>

                    <p class="veld">
                        <label for="personen">Aantal personen *</label>
                        <select id="personen" name="personen" required>
                            <option value="" disabled selected>Kies aantal</option>
                            <option value="1">1 persoon</option>
                            <option value="2">2 personen</option>
                            <option value="3">3 personen</option>
                            <option value="4">4 personen</option>
                            <option value="5">5 personen</option>
                            <option value="6+">6 of meer</option>
                        </select>
                    </p>

                    <p class="veld">
                        <label for="datum">Datum *</label>
                        <input type="date" id="datum" name="datum" required>
                    </p>

                    <p class="veld">
                        <label for="tijd">Tijd *</label>
                        <select id="tijd" name="tijd" required>
                            <option value="" disabled selected>Kies tijdstip</option>
                            <option value="12:00">12:00</option>
                            <option value="12:30">12:30</option>
                            <option value="13:00">13:00</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="18:30">18:30</option>
                            <option value="19:00">19:00</option>
                            <option value="19:30">19:30</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                        </select>
                    </p>

                    <p class="veld breed">
                        <label for="opmerkingen">Opmerkingen (allergieën, dieetwensen)</label>
                        <textarea id="opmerkingen" name="opmerkingen" placeholder="Bijv. notenallergie, rolstoeltoegankelijkheid gewenst..."></textarea>
                    </p>
                </fieldset>

                <p class="veld breed">
                    <button type="submit" class="btn">Reserveer</button>
                </p>
            </form>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="lib/app.js"></script>
</body>
</html>