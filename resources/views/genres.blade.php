<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Genres</title>
</head>

<body>
    <h2>Genre List</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Genre Type</th>
            </tr>
        </thead>
        @foreach ($genres as $item)
        <tbody>
            <tr>
                <td>{{ $item['id'] }}</td>
                <td>{{ $item['genre'] }}</td>
            </tr>
        </tbody>
        @endforeach
</body>

</html>