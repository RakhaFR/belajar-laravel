<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create Genre</title>
</head>
<body>
     <h1>create</h1>
        <form action="{{ route('genre.store') }}" method="POST">
            @csrf
            <label for="">name</label>
            <input type="text" name="name" id="">
            <button type="submit">submit</button>
        </form>
</body>
</html>
