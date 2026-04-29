<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            margin: 0;
        }

        h1 {
            text-align: center;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            padding: 15px;
            background: #222;
            color: white;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background: white;
            width: 250px;
            margin: 15px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn {
            display: inline-block;
            margin-top: 5px;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
        }

        .add { background: green; }
        .edit { background: orange; }
        .delete { background: red; border: none; cursor: pointer; }

    </style>
</head>

<body>

<div class="topbar">
    <div>🛍️ Mi Tienda</div>
    <div>
        <a href="{{ route('products.create') }}">➕ Crear producto</a>
        <a href="{{ route('cart.index') }}">🛒 Ver carrito</a>
    </div>
</div>

<h1>Productos</h1>

<div class="container">
@foreach($products as $product)
    <div class="card">

        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}">
        @endif

        <h3>{{ $product->name }}</h3>
        <p>{{ $product->description }}</p>
        <strong>$ {{ $product->price }}</strong>

        <br><br>

        <!-- 🛒 AGREGAR -->
        <a class="btn add" href="{{ route('cart.add', $product->id) }}">
            🛒 Agregar
        </a>

        <br><br>

        <!-- ✏️ EDITAR -->
        <a class="btn edit" href="{{ route('products.edit', $product) }}">
            ✏️ Editar
        </a>

        <!-- 🗑 ELIMINAR -->
        <form action="{{ route('products.destroy', $product) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn delete" type="submit">🗑 Eliminar</button>
        </form>

    </div>
@endforeach
</div>

</body>
</html>