@extends('layouts.app')

{{-- Título de la pestaña con el nombre del grupo --}}
@section('title', $taldea->name)

@section('content')
{{-- Nombre del grupo seleccionado --}}
<h1>{{ $taldea->name }}</h1>

<h2>Taldeko ikasleak</h2>

{{-- Si el grupo no tiene alumnos, mostramos un mensaje; si tiene, los listamos --}}
@if ($taldea->students->isEmpty())
    <p>Talde honetan ez dago ikaslerik.</p>
@else
    <ul>
        {{-- Accedemos a la relación $taldea->students cargada con Group::with('students') --}}
        @foreach ($taldea->students as $ikaslea)
            <li>
                <a href="{{ route('student.show', ['id' => $ikaslea->id]) }}">
                    {{ $ikaslea->name }} {{ $ikaslea->surnames }}
                </a>
                ({{ $ikaslea->age }} urte)
            </li>
        @endforeach
    </ul>
@endif

{{-- Enlace para volver a la lista de grupos --}}
<a href="{{ route('group.index') }}">Atzera</a>

@endsection
