<!DOCTYPE html>
<html>
<head>
    <title>Edit Activity</title>
</head>
<body>

<h1>Edit Activity</h1>

<form action="{{ route('grades.update', $grade->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Activity:</label>
    <input type="text" name="activity_name" value="{{ $grade->activity_name }}">

    <br>

    <label>Type:</label>
    <input type="text" name="type" value="{{ $grade->type }}">

    <br>

    <label>Grade:</label>
    <input type="number" step="0.01" name="grade" value="{{ $grade->grade }}">

    <br>

    <label>Date:</label>
    <input type="date" name="date" value="{{ $grade->date }}">

    <br>

    <label>Comment:</label>
    <textarea name="comment">{{ $grade->comment }}</textarea>

    <br>

    <button type="submit">Update</button>
</form>

<a href="{{ route('subjects.show', $grade->subject_id) }}">Back</a>

</body>
</html>