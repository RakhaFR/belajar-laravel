<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <p>Genres List</p>
    <table border="1" style="padding: 3px">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($genres as $genre)
            <tr>
                    <td>{{ $genre->id }}</td>
                    <td>{{ $genre->name }}</td>
                    <td><a href="{{ route('genre.edit', $genre->id) }}"><button>Edit</button></a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('genre.create') }}"><button style="margin-top: 20px">create new data</button></a>
</body>
</html>
