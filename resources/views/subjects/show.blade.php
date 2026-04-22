<!DOCTYPE html>
<html>
<head>
    <title>View Subject</title>
</head>
<body>
    <h1>Subject Details</h1>

    <p><strong>ID:</strong> {{ $subject->id }}</p>
    <p><strong>Name:</strong> {{ $subject->name }}</p>

    <h2>Gradable Activities</h2>

    @if($subject->grades->count() > 0)
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Activity</th>
                    <th>Type</th>
                    <th>Grade</th>
                    <th>Date</th>
                    <th>Comment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subject->grades as $grade)
                    <tr>
                        <td>{{ $grade->id }}</td>
                        <td>{{ $grade->activity_name }}</td>
                        <td>{{ $grade->type }}</td>
                        <td>{{ $grade->grade ?? 'N/A' }}</td>
                        <td>{{ $grade->date }}</td>
                        <td>{{ $grade->comment }}</td>

                        {{-- Actions: Edit and Delete --}}
                        <td>
                            <a href="{{ route('grades.edit', $grade->id) }}">Edit</a>

                            <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No grades registered for this subject yet.</p>
    @endif


    <a href="{{ route('subjects.index') }}">Back</a>
    <a href="{{ route('grades.create', ['subject_id' => $subject->id]) }}">
        Add Activity
    </a>
</body>
</html>