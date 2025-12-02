{{--extiende la vista de la tabla--}}
@extends('dashboard/layout')

@section('content')

    {{--link para crear un registro--}}
    <a class="btn btn-primary my-4" href="{{ route('category.create')}}" target="blank">CREAR 📖</a>

    <table class="table mb-3">
      <thead>
          <tr>
            <th>
                Id
            </th>
            <th>
                Titulo
            </th>
                <th>
                    Opciones
                </th>
               </tr>
      </thead>
      <tbody>
        {{---trae los datos desde la base de datos y los pinta en los campos de la tabla de forma dinamica
              ---}}
         @foreach ($categories as $c)
             <tr>
                 <td>
                    {{ $c->id }}
                 </td>
                <td>
                    {{ $c->title }}
                </td>
                  <td>
                    {{--link para editar un registro en el crud---}}
                 <a class="btn btn-success my-2" href="{{ route('category.edit', $c)}}">EDITAR 📝</a>
                 {{--link para mostrar un detalle  en el crud---}}
                 <a class="btn btn-dark my-2" href="{{ route('category.show', $c)}}">VER 😶</a>

                 {{--elimina el registro del formulario---}}
                 <form action="{{route('category.destroy', $c)}}" method="post">
                    @method('DELETE')
                    @csrf
                    <button class="btn btn-danger my-2" type="submit">Eliminar 🗑️</button>
                 </form>
                  </td>
             </tr>
         @endforeach
      </tbody>
    </table>


      {{---componente de paginacion---}}
    {{ $categories->links() }}
@endsection

