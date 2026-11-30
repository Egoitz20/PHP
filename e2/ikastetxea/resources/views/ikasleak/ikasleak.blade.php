@extends('layouts.app')

@section('title', 'Ikasleak')

@section('content')

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Izena</th>
            <th>Adina</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($ikasleak as $ikaslea)
        <tr>
            <td>{{ $ikaslea['id'] }}</td>
            <td>{{ $ikaslea['izena'] }}</td>
            <td>{{ $ikaslea['adina'] }}</td>
            <td><a href="{{ route('student.show', ['id' => $ikaslea['id']]) }}">Fitxa</a></td>
        </tr>
        @endforeach
    </tbody>
</table>

<form action="{{ route('student.index') }}" method="GET">
    <input type="number" name="adinMax" id="adinMax" value="{{ request('adinMax') }}">
    <input type="submit" value="Filtratu">
    <a href="{{ route('student.index') }}">Reset</a>
</form>

@endsection
