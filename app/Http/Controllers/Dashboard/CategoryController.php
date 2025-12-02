<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\PutRequest;
use App\Http\Requests\Category\StoreRequest;
use App\Models\Category;


class CategoryController extends Controller
{
    
    public function index()
    {
         
        //Obtiene todos los registros de la tabla category$category y los guarda en la variable $category.
        //$category = Category::get();


        //pagina los registros de la base de datos en laravel..
        $categories = Category::paginate(2);
       
        //retorna la vita del index....
        return view('dashboard/category-create/index', compact('categories'));

    }

    public function create()
    {

       

        //devuelve el objeto del formulario
        $category =  new Category();
        

        //retorna la vista del formulario
        return view('dashboard.category-create.create', compact('category'));
    }

    public function store(StoreRequest $request)
    {
       


        //se puede registrar en el formulario opcion 1 y valida a su vez el formulario
        Category::create($request->validated());

        //retorna la vista del index
        return to_route('category.index');



        
    }

    public function show(Category $category)
    {
        //retorna la vista del show
        return view ('dashboard/category-create/show',['category' => $category]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //devulve los valores especificos como el id y el titulo...
        $categories = Category::pluck('id', 'title');

        //retorna la vista del formulario
        return view('dashboard.category-create.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PutRequest $request, Category $category)
    {
      
        //actualiza el form y valida los campos..
        $category->update($request->validated());
        //retorna la vista del index
        return to_route('category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //elimina el registro
        $category->delete();
        return to_route('category.index');
    }
}
