<!DOCTYPE html>
<html>
<head>
    <title>Vendors</title>
</head>
<body>
    <h1>Leveranciers</h1>

    <a href="/vendors/create">Nieuwe leverancier toevoegen</a>

    <table border="1" cellpadding="6">
        <tr>
            <th>Nr</th>
            <th>Bedrijfsnaam</th>
            <th>Contactpersoon</th>
            <th>Plaats</th>
            <th>Email</th>
        </tr>
        @foreach ($vendors as $vendor)
        <tr>
            <td>{{ $vendor->leveranciersnummer }}</td>
            <td>{{ $vendor->bedrijfsnaam }}</td>
            <td>{{ $vendor->contactpersoon }}</td>
            <td>{{ $vendor->plaats }}</td>
            <td>{{ $vendor->email }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
