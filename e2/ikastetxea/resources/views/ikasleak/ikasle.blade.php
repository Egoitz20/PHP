@extends('layouts.app')

@section('title', $ikaslea['izena'])

@section('content')
<h1>Ikaslearen fitxa</h1>

<ul>
    <li>ID: {{ $ikaslea['id'] }}</li>
    <li>Izena: {{ $ikaslea['izena'] }}</li>
    <li>Adina: {{ $ikaslea['adina'] }}</li>
</ul>

<a href="{{ route('student.index') }}">Atzera</a>

@endsection
