<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Nuovo messaggio</title>
</head>
<body>

    <h1>Nuovo messaggio dal form di contatto</h1>

    <p><strong>Nome:</strong> {{ $contactData['name'] }}</p>
    <p><strong>Email:</strong> {{ $contactData['email'] }}</p>
    <p><strong>Messaggio:</strong></p>
    <p>{{ $contactData['message'] }}</p>

</body>
</html>