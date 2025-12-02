@extends('dashboard.layout')

@section('content')

{{--incluye script de validaciones--}}
@include('dashboard/fragment/errors-form')

   {{--extrae la informacion de los libros --}}
  <h1>{{ $category->title }}</h1>

@endsection