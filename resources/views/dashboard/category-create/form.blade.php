  {{--protege para evitar clonar el formulario--}}
     @csrf

     <h1>
      {{ isset($category->id) ? "Editar Categoria {$category->id}" : 'Crear Categoria' }}
  </h1>
<label for="">Titulo</label>
<input type="text" name="title" class="form-control" value="{{ old('title', $category->title) }}">

<label for="">Slug</label>
<input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}">

        <button type="submit"  class="btn btn-success mt-3" >Enviar</button>
