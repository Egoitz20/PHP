@extends('layouts.app')

{{-- Usamos ->name porque $ikaslea ahora es un objeto Eloquent, no un array --}}
@section('title', $ikaslea->name)

@section('content')
<h1>Ikaslearen fitxa</h1>

<ul>
    <li>ID: {{ $ikaslea->id }}</li>
    <li>Izena: {{ $ikaslea->name }}</li>
    <li>Abizenak: {{ $ikaslea->surnames }}</li>
    <li>Adina: {{ $ikaslea->age }}</li>
</ul>

<a href="{{ route('student.index') }}">Atzera</a>

@endsection
