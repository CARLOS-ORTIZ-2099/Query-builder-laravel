<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');
});

// visualizar datos
Route::get('/data', function () {
  // $posts =  DB::table('posts')->where('id', '>=', '3')->get();
  // $posts = DB::table('posts')->find('1');
  $posts = DB::table('posts')->pluck('title', 'id');
  return $posts;
});

// Resultados de fragmentación
Route::get('/chunks', function () {
  // con chunks
  /*   $users = DB::table('users')->orderBy('id')->chunk('100', function ($users) {
      foreach ($users as  $user) {
        echo $user->name . "<br/>";
      }
    }); 
  */

  // con lazy
  $users = DB::table('users')->orderBy('id')->lazy('100')->each(function ($user) {
    echo $user->name . "<br/>";
  });
  return $users;
});


// Agregados
Route::get('/agregados', function () {
  echo DB::table('users')->count('id') . " registros <br/>";
  echo DB::table('users')->min('id') . " minimo <br/>";
  echo DB::table('users')->max('id') . " máximo <br/>";
  echo DB::table('users')->avg('id') . " promedio <br/>";

  if (DB::table('users')->where('id', '1')->exists()) {
    echo "existe la columna";
  } else {
    echo "no existe la columna";
  }
});

// clausulas
Route::get('/clausulas', function () {
  // select
  //return DB::table('users')->select('id', 'name')->get();
  // joins
  /* return DB::table('posts')
    ->join('users', 'posts.user_id', '=', 'users.id')
    ->join('categories', 'posts.category_id', '=', 'categories.id')
    ->select(
      'users.*',
      'categories.name as category_name',
      'categories.id as category_id',
      'posts.id as post_id',
      'posts.content',
      'posts.title'
    )
    ->get(); 
  */

  // where
  /* return DB::table('users')
    //->where('id', '<', 6)
    ->where(
      [
        ['id', '>=', 6],
        ['id', '<=', 10]
      ]
    )
    ->select('id', 'name')
    ->get();
  */

  // orwhere (disyunción) y wherenot(exclusión) 
  /*  return DB::table('users')
    //->where('email', 'like', '%example.org')
    //->orWhere('email', 'like', '%example.net')
    ->whereNot('email', 'like', '%example.com')
    ->get();
  */
  // más clausulas where
  return DB::table('users')
    ->whereBetween('id', [5, 10])
    //->whereNotBetween('id', [5, 10])
    // ->whereIn('id', [1, 2, 3, 10])
    // ->whereNotIn('id', [1, 2, 3, 10])
    // ->whereDate('created_at', '>', '2025-09-01')
    //->whereMonth('created_at', '>=', '10')
    ->get();
});


// Expresiones sin procesar
Route::get('/expresiones', function () {
  return DB::table('users')->select('id', 'name')
    ->selectRaw('CONCAT(name, " ", email) as full_name')
    ->whereRaw('id >=2 AND id <=10')
    ->get();
});


// Agrupación-lógica
Route::get('/Agrupación-lógica', function () {
  return DB::table('users')
    ->where('id', '>=', 10)
    ->where(function ($query) {
      $query->where('email', 'like', '%example.org')
        ->orWhere('email', 'like', '%example.net');
    })
    ->get();

  /* Se usa agrupación lógica con where(function) para encapsular 
     condiciones OR dentro de una cláusula AND principal. Esto evita 
     ambigüedades en la generación de SQL y mejora la legibilidad del 
     código. 
  */

  /* SQL EQUIVALENTE
    SELECT * FROM users WHERE id >= 10 
      AND 
    ('email' like '%example.org' OR 'email' like 'example.net') 
  */
});

// Ordenar registros
Route::get('/ordenar', function () {
  return DB::table('users')
    //->orderBy('id', 'desc')
    //->latest('id')
    //->oldest('id')
    ->inRandomOrder()
    ->get();
});

// Agrupar registros
Route::get('/agrupar', function () {
  return DB::table('posts')
    ->select('user_id', DB::raw('COUNT(*) as total'))
    ->groupBy('user_id')
    ->having('total', '>=', 2)
    ->get();
});


// Límite y compensación de registros
Route::get('/limit', function () {
  return DB::table('users')
    ->limit(10)
    ->offset(10)
    ->get();
});

// Clausulas condicionales
Route::get('/condicionales', function () {
  $bolean = true;
  return DB::table('posts')
    ->when($bolean, function ($query) {
      $query->where('id', '>=', 5);
    })->get();
});

// Insertar registros
Route::get('/insertar', function () {
  // inserta si todo va bien pero ignora aquellos registros que den un erro en la inserción
  /*   DB::table('users')->insertOrIgnore(
    [
      [
        'name' => 'bruno',
        'email' => 'bruno1@gmail.com',
        'password' => bcrypt('123456')
      ],
      [
        'name' => 'fernanda',
        'email' => 'fernanda@gmail.com',
        'password' => bcrypt('123456')
      ],
      [
        'name' => 'arcadio',
        'email' => 'arcadio@gmail.com',
        'password' => bcrypt('123456')
      ]
    ]
  ); 
  */

  // si el rsgistro a insertar no existe lo crea, caso contrario lo actualiza
  // el primer parametro representa los datos a cerar o actualizar
  // el segundo array representa el campo por el cual se decidira si dicho regisro existe
  // el tercer array representa el o los campos a actualizar en caso el registro no exista
  DB::table('users')->upsert(
    [
      'name' => 'jose segundo',
      'email' => 'arcadio@gmail.com',
      'password' => bcrypt('123456')
    ],
    ['email'],
    ['name']
  );
  echo "creado o modificado satisfactoriamente";
});

// Actualizar registros
Route::get('/actualizar', function () {
  DB::table('users')->where('id', '1007')->update(
    [
      'name' => 'Aureliano buendia'
    ]
  );
  echo " se actualizo correctamente";
});

// Incrementar y Decrementar
Route::get('/incdec', function () {
  DB::table('posts')
    ->where('id', 1)
    ->decrement('rating', 1);
  // ->increment('rating', 1);
  echo " se incremento o decremento correctamente";
});


// Eliminar registros
Route::get('/eliminar', function () {
  DB::table('posts')
    ->where('id', 1)
    ->delete();
  echo " se elimino correctamente";
});

// Paginación

Route::get('/paginacion', function () {
  // de esta forma hacemos que aunque tengamos más de 1 paginación, cada una sea independiente de la otra
  $users =  DB::table('users')->paginate(3, ['*'], 'page-user');
  $posts = DB::table('posts')->paginate(3, ['*'], 'posts-page');
  //return $users;
  //return $posts;
  return view('paginacion', ['users' => $users, 'posts' => $posts]);
});



// SELECT * FROM posts asc LIMIT 5 OFFSET 2;
//SELECT  user_id ,COUNT(user_id) as 'total' FROM posts GROUP BY user_id;

// ALTER TABLE posts ADD COLUMN rating INT DEFAULT 0;

/* CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content TEXT,
  title VARCHAR(50),
  date DATE DEFAULT '2025-10-01',
  user_id 	bigint(20) UNSIGNED,
  category_id INT,

  FOREIGN KEY (user_id) REFERENCES users (id),
  FOREIGN KEY (category_id) REFERENCES categories (id)
  
);

INSERT INTO posts (content, title, user_id, category_id) VALUES(
  'holamundo', 'titulo 1', 3,1
),('holamundo', 'titulo 2',4,2),
('holamundo', 'titulo 3',5,3),
('holamundo', 'titulo 3',6,4);

DROP TABLE IF EXISTS posts;

 */

/* 
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50)
);

DROP TABLE IF EXISTS categorys;

INSERT INTO categories (name) VALUES('category1'),
('category2'),
('category3'),
('category4'); */
