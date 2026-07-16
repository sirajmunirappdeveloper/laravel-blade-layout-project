@extends('layout')

@section('content')

<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
</head>
<body>

    <h1>Students Record</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Course</th>
        </tr>

        @foreach($students as $student)
        <tr>
            <td><?php echo $student->id; ?></td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->age }}</td>
            <td>{{ $student->course }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>

@endsection