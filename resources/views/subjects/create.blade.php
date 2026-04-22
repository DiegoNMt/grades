<!DOCTYPE html>
<html>
<head>
    <title>Create Subject</title>
</head>
<body>
    <h1>Create Subject</h1>

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name">
        <button type="submit">Save</button>
    </form>

    <a href="{{ route('subjects.index') }}">Back</a>
</body>
</html>