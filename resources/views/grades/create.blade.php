<!DOCTYPE html>
<html>
<head>
    <title>Add Activity</title>
</head>
<body>

<h1>New Activity</h1>

<form action="{{ route('grades.store') }}" method="POST">
    @csrf

    <input type="hidden" name="subject_id" value="{{ $subject_id }}">

    <label>Activity Name:</label>
    <input type="text" name="activity_name">

    <br>

    <label>Type:</label>
    <input type="text" name="type" placeholder="Homework / Exam">

    <br>

    <label>Grade (optional):</label>
    <input type="number" step="0.01" name="grade">

    <br>

    <label>Date:</label>
    <input type="date" name="date">

    <br>

    <label>Comment:</label>
    <textarea name="comment"></textarea>

    <br>

    <button type="submit">Save</button>
</form>

</body>
</html>