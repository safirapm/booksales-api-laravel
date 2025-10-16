<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books</title>

    <style>
    </style>
</head>

<body>
    <h2>Selamat datang di Toko Booksales!</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>
        </thead>
        @foreach ($books as $book)
        <tbody>
            <tr>
                <td>{{ $book['title'] }}</td>
                <td>{{ $book['description'] }}</td>
                <td>{{ $book['price'] }}</td>
                <td>{{ $book['stock'] }}</td>
            </tr>
        </tbody>
        @endforeach
    </table>

</body>

</html>