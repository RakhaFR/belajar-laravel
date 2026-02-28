<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <label for="">email</label>
        <input type="email" name="email" id="">
        <br>
        <label for="">password</label>
        <input type="password" name="password" id="">
        <br>
        <button type="submit">submit</button>
    </form>
</body>
</html>
