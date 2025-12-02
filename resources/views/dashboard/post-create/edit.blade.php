@extends('dashboard.layout')

@section('content')

{{--incluye script de validaciones--}}
@include('dashboard/fragment/errors-form')


    <form action="{{ route('post.update', $post->id) }}" method="post" enctype="multipart/form-data">
        @method('PATCH')
        {{--incluye el formulario--}}
         @include('dashboard/post-create/form', [ 'task'=>'edit' ])
    </form>
@endsection