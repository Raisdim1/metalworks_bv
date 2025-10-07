<!DOCTYPE html>
<html>
<head>
    <title>Vendor toevoegen</title>
</head>
<body>
    <h1>Nieuwe leverancier toevoegen</h1>

    <form action="/vendors" method="POST">
        @csrf
        <label>Bedrijfsnaam:</label>
        <input type="text" name="bedrijfsnaam"><br>

        <label>Contactpersoon:</label>
        <input type="text" name="contactpersoon"><br>

        <label>Adres:</label>
        <input type="text" name="adres"><br>

        <label>Postcode:</label>
        <input type="text" name="postcode"><br>

        <label>Plaats:</label>
        <input type="text" name="plaats"><br>

        <label>Telefoonnummer:</label>
        <input type="text" name="telefoonnummer"><br>

        <label>Email:</label>
        <input type="email" name="email"><br><br>

        <button type="submit">Opslaan</button>
    </form>
</body>
</html>

