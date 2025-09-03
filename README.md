# Laravel Query Builder

El Query Builder de Laravel proporciona una interfaz fluida y expresiva para construir consultas SQL sin escribir directamente el SQL. Es una alternativa poderosa a Eloquent.

## ¿Por qué usar Query Builder?

-   Evita errores de sintaxis SQL.
-   Permite construir consultas dinámicas y seguras.
-   Facilita la lectura y mantenimiento del código.
-   Compatible con múltiples motores de base de datos.

## Métodos principales

| Método      | Descripción                         |
| ----------- | ----------------------------------- |
| `select()`  | Define las columnas a seleccionar   |
| `where()`   | Agrega condiciones `AND`            |
| `orWhere()` | Agrega condiciones `OR`             |
| `join()`    | Une tablas relacionadas             |
| `orderBy()` | Ordena los resultados               |
| `groupBy()` | Agrupa por columnas                 |
| `having()`  | Filtra grupos (usado con `groupBy`) |
| `limit()`   | Limita la cantidad de resultados    |
| `offset()`  | Salta una cantidad de resultados    |

## Ejemplos prácticos

### Seleccionar usuarios

```php
  DB::table('users')
    ->get();
```

### Seleccionar usuarios con email específico

```php
  DB::table('users')
    ->where('email', 'like', '%@example.com')
    ->get();
```

### Insertar registros

```php
  DB::table('users')->insertOrIgnore(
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
```

### Actualizar registros

```php
  DB::table('users')->where('id', '1007')->update(
    [
      'name' => 'Aureliano buendia'
    ]
  );
```

### Eliminar registros

```php
  DB::table('posts')
    ->where('id', 1)
    ->delete();
```

### Agregaciones

```php
  echo DB::table('users')->count('id') . " registros <br/>";
  echo DB::table('users')->min('id') . " minimo <br/>";
  echo DB::table('users')->max('id') . " máximo <br/>";
  echo DB::table('users')->avg('id') . " promedio <br/>";
```

### Agrupar registros

```php
  return DB::table('posts')
    ->select('user_id', DB::raw('COUNT(*) as total'))
    ->groupBy('user_id')
    ->having('total', '>=', 2)
    ->get();
```

### Agrupación lógica

```php
  DB::table('users')
  ->where('id', '>=', 10)
  ->where(function ($query) {
    $query->where('email', 'like', '%example.org')
      ->orWhere('email', 'like', 'example.net');
  })
  ->get();

  /* SQL EQUIVALENTE
    SELECT * FROM users WHERE id >= 10
      AND
    ('email' like '%example.org' OR 'email' like 'example.net')
  */
```

### Join con otra tabla

```php
  DB::table('posts')
  ->join('users', 'posts.user_id', '=', 'users.id')
  ->select('posts.*', 'users.name')
  ->get();

```

## Referencia

**https://laravel.com/docs/12.x/queries**
