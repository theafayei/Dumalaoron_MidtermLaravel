
@extends('app')

@section('content')
    <h1 class="mb-3">Classrooms</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Room Number</th>
                <th>Section</th>
                <th>Capacity</th>
            </tr>
        </thead>
        <tbody>
        @foreach($teachers as $teacher)
            <tr>
                <td>{{ $teacher->name }}</td>
                <td>{{ $teacher->email }}</td>
                <td>
                    @foreach($teacher->classrooms as $classroom)
                        <span class="badge bg-primary">{{ $classroom->room_number }}</span>
                    @endforeach
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
