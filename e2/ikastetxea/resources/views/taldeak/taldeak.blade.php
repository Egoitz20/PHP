@extends('layouts.app')

@section('title', 'Taldeak')

@section('content')

<table>
    <thead>
        <tr>
            <th>Taldea</th>
            <th>Ikasle kopurua</th>
        </tr>
    </thead>
    <tbody>
        {{-- Recorremos cada grupo ($taldea) obtenido desde Group::withCount('students')->get() --}}
        @foreach ($taldeak as $taldea)
        <tr>
            {{-- Enlace al detalle del grupo pasando su ID a la ruta group.show --}}
            <td><a href="{{ route('group.show', ['id' => $taldea->id]) }}">{{ $taldea->name }}</a></td>
            {{-- students_count es el campo numérico generado automáticamente por withCount('students') --}}
            <td>{{ $taldea->students_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection