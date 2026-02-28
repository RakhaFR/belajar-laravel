<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Genre</title>
</head>
<body></body>
     <h1>Edit Genre</h1>
        <form action="{{ route('genre.update', $genre->id) }}" method="POST">
            @csrf
            @method("PUT")
            <label for="">name</label>
            <input type="text" name="name" id="" value="{{ $genre->name }}">
            <button type="submit">submit</button>
        </form>
</body>
</html>
