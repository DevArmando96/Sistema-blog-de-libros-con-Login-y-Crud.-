<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PutRequest;
use App\Http\Requests\Post\StoreRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Termwind\Components\Dd;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         
        //Obtiene todos los registros de la tabla posts y los guarda en la variable $posts.
        //$posts = Post::get();


        //pagina los registros de la base de datos en laravel..
        $posts = Post::paginate(2);
       
        //retorna la vita del index....
        return view('dashboard/post-create/index', compact('posts'));




        //$post = Post::find(1);
        //dd($post->category->title);

        //Busca y obtiene de la base de datos la categoría con ID = 1
        //$category = Category::find(1);
        // Muestra (y detiene la ejecución) el título del tercer post asociado a esa categoría
        //dd($category->posts[2]->title);



        //objeto de para insertar a la base de datos por ORM..
        //$post = Post::create(
        //dd(Post::find(1));



        //objeto para consultar en laravel por ORM.
        //$post = Post::find(1)->delete();

        //Equivalente al var_dump en php por medio de laravel....
        //dd($post);




        //objeto para actualizar en la base de datos por ORM
        //$post->update(

        //eliminar objeto de la base de datos por ORM..
        //$post->delete();

        /*[

            //mismos campos que en la base de datos intanta insertar en la tabla post,
            //pero antes se tiene que crear el dato en la bd de categories
          'title' => '',
          'slug' => 'test slug',
          'content' => 'test content',
          'category_id' => 1,
          'description' => 'test description',
          'posted' => 'not',
          'image' => 'test image'

          ]


        );  */

        //dd($post->title);

        //return 'index';
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        //devulve los valores especificos como el id y el titulo...
        $categories = Category::pluck('id', 'title');

        //devuelve el objeto del formulario
        $post =  new Post();
        

        //retorna la vista del formulario
        return view('dashboard.post-create.create', compact('categories', 'post'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        //con esta funcion se puede ver lo que se esta enviando al formulario de cada campo por larave

        //opcion 1
        //dd(request()->get('title'));

        //opcion2
        //dd($request->all()['title']);




        //validacion para los formularios en laravel..
        /*$request->validate([
       'title' => 'required|min:5|max:500',
       'slug' => 'required|min:5|max:500',
       'content' => 'required|min:7',
       'category_id' => 'required|integer',
       'description' => 'required|min:7',
       'posted' => 'required',
        ]);

        echo'not';*/


        //validacion para los formularios en laravel opcion 2..
        /*$validated = Validator::make($request->all(),

            [

                'title' => 'required|min:5|max:500',
                'slug' => 'required|min:5|max:500',
                'content' => 'required|min:7',
                'category_id' => 'required|integer',
                'description' => 'required|min:7',
                'posted' => 'required',

            ]
        );

        dd($validated->fails());*/



        /*$request->validate([
       'title' => 'required|min:5|max:500',
       'slug' => 'required|min:5|max:500',
       'content' => 'required|min:7',
       'category_id' => 'required|integer',
       'description' => 'required|min:7',
       'posted' => 'required',
        ]);

        echo'not';*/


        //se puede registrar en el formulario opcion 1 y valida a su vez el formulario
        Post::create($request->validated());

        //retorna la vista del index
        return to_route('post.index');



        //opcion 2...
        /*Post::create(


            [

                'title' => $request->all()['title'],
                'slug' => $request->all()['slug'],
                'content' => $request->all()['content'],
                'category_id' => $request->all()['category_id'],
                'description' => $request->all()['description'],
                'posted' => $request->all()['posted'],
                //'image' => $request->all()['image'],
            ]
        );*/

        //dd(request()->get('title'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //retorna la vista del show
        return view ('dashboard/post-create/show',['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //devulve los valores especificos como el id y el titulo...
        $categories = Category::pluck('id', 'title');

        //retorna la vista del formulario
        return view('dashboard.post-create.edit', compact('categories', 'post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PutRequest $request, Post $post)
    {
        //recoge la variable data de los datos y los valida 
        $data = $request->validated();
       

        //valida si el usuario subio la image
        if (isset($data['image'])){
          $data['image'] = $filename = time().'.'.$data['image']->extension();
          $request->image->move(public_path('uploads/posts'),$filename);
        }
        //image



        //actualiza el form y valida los campos..
        $post->update($data);
        //retorna la vista del index
        return to_route('post.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //elimina el registro
        $post->delete();
        return to_route('post.index');
    }
}
