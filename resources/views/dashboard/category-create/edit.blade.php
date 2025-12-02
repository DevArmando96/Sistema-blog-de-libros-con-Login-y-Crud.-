@extends('dashboard.layout')

@section('content')

{{--incluye script de validaciones--}}
@include('dashboard/fragment/errors-form')


    <form action="{{ route('category.update', $category->id) }}" method="post">
        @method('PATCH')
        {{--incluye el formulario--}}
         @include('dashboard/category-create/form', [ 'task'=>'edit' ])
    </form>
@endsection