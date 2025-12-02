<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
     
     body {
       
         background-color: black; 

     }
     
     h1 {
        color: yellowgreen;
        text-align: center;
        
      }


    </style>
</head>
<body>

    <h1>bienvenido a laravel</h1>
     <!--para redireccionar la ruta desde la vista-->
    <!--opcion 1--->
     <!--<a href="/crud">Crud</a>-->
      <!--opcion 2--->
    <a href="{{route ("crud")}}">CRUD</a>

</body>
</html>