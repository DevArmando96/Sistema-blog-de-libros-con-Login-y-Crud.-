@extends('dashboard.layout')

@section('content')

{{--incluye script de validaciones--}}
@include('dashboard/fragment/errors-form')


    <form action="{{ route('category.store') }}" method="post">
        {{--incluye el formulario--}}
         @include('dashboard/category-create/form')
    </form>
@endsection