<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
</head>
<body>
    <h1>Hello, {{ $name->isEmpty() ? 'World' : $name }}!</h1>
    <form>
        <label for="name">Your name</label>
        <input id="name" name="name" value="{{ $name }}" maxlength="50">
        <button type="submit">Say hello</button>
    </form>
</body>
</html>
