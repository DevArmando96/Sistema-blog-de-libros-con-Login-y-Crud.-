{{--importante mantener el mismo nombre del la clase layout para que funcione---}}
@extends('dashboard.layout')

@section('content')

{{--incluye script de validaciones--}}
@include('dashboard/fragment/errors-form')


    <form action="{{ route('post.store') }}" method="post">
        {{--incluye el formulario--}}
         @include('dashboard/post-create/form')
    </form>
@endsection