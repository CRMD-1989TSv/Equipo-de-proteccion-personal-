@extends('layouts.app')

@section('content')
    {{-- Formulario principal --}}
    <form action="{{ url('/valeEquipo') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Aquí se incluye el formulario --}}
        @include('valeEquipo.form')

    </form>
@endsection
