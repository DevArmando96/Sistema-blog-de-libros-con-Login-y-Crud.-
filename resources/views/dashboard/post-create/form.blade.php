  {{-- protege para evitar clonar el formulario --}}
  @csrf

  <h1>
      {{ isset($post->id) ? "Editar Post {$post->id}" : 'Crear Post' }}
  </h1>
  <label for="">Titulo</label>
  <input type="text" class="form-control" name="title" value="{{ old('title', $post->title) }}">

  <label for="">Slug</label>
  <input type="text" class="form-control" name="slug" value="{{ old('slug', $post->slug) }}">

  <label for="">Contenido</label>
  <textarea name="content" class="form-control">{{ old('content', $post->content) }}</textarea>



  <!--para traer datos desde la base de datos en laravel..--->
  <label for="">Categoria</label>
  <select name="category_id" class="form-control">
      @foreach ($categories as $title => $id)
          <option {{ old('category_id', $post->category_id) == $id ? 'selected' : '' }} value="{{ $id }}">
              {{ $title }}</option>
      @endforeach
  </select>



  <label for="">Descripcion</label>
  <textarea name="description" class="form-control">{{ old('description', $post->description) }}</textarea>


  <label for="">Posteado</label>
  <select name="posted" class="form-control">
      <option {{ old('posted', $post->posted) == 'not' ? 'selected' : '' }} value="not">Not</option>
      <option {{ old('posted', $post->posted) == 'yes' ? 'selected' : '' }} value="yes">Yes</option>
  </select>


  @if (isset($task) && $task == 'edit')
      {{-- valida la imagen para subir- --}}
      <div class="flex flex-col space-y-2">
  <label for="image" class="text-gray-700 font-semibold">Imagen</label>
  
  <!-- Input oculto -->
  <input id="image" type="file" name="image" class="hidden">
  
  <!-- Label estilizado como botón -->
  <label for="image"
         class="cursor-pointer bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md text-center inline-block">
    Seleccionar archivo
  </label>
  
  <!-- Texto que muestra el nombre del archivo seleccionado -->
  <span id="file-name" class="text-gray-500 text-sm"></span>
</div>
  @endif





  <button class="btn btn-success mt-3" type="submit">Enviar</button>
