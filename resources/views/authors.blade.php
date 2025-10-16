<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authors</title>
</head>

<body>
    <h2>Authors List</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Author Name</th>
                <th>Description</th>
            </tr>
        </thead>
        @foreach ($authors as $author)
        <tbody>
            <tr>
                <td>{{ $author['name'] }}</td>
                <td>{{ $author['description'] }}</td>
            </tr>
        </tbody>
        @endforeach
</body>

</html>