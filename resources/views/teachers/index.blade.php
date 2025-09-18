
@extends('app')

@section('content')
    <h1 class="mb-3">Teachers</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Advisory</th>
            </tr>
        </thead>
        <tbody>
        @foreach($teachers as $teacher)
            <tr>
                <td>{{ $teacher->name }}</td>
                <td>{{ $teacher->classroom->room_number }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
