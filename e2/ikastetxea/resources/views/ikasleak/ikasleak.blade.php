@extends('layouts.app')

@section('title', 'Ikasleak')

@section('content')

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Izena</th>
            <th>Abizenak</th>
            <th>Adina</th>
            <th>Fitxa</th>
        </tr>
    </thead>
    <tbody>
        {{-- Ahora $ikaslea es un objeto del modelo Student, por eso accedemos con -> en lugar de ['...'] --}}
        @foreach ($ikasleak as $ikaslea)
        <tr>
            <td>{{ $ikaslea->id }}</td>
            <td>{{ $ikaslea->name }}</td>
            <td>{{ $ikaslea->surnames }}</td>
            <td>{{ $ikaslea->age }}</td>
            {{-- Enlace a la ficha individual del alumno pasando su ID a la ruta student.show --}}
            <td><a href="{{ route('student.show', ['id' => $ikaslea->id]) }}">Fitxa</a></td>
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
