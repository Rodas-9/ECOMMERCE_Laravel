<!DOCTYPE html>
<html>
<head>
    <title>Carrito</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            text-align: center;
        }

        .item {
            background: white;
            margin: 10px auto;
            padding: 10px;
            width: 300px;
            border-radius: 8px;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            margin-top: 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
        }

        .delete { background: red; }
        .buy { background: green; }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>

<h1>🛒 Carrito de compras</h1>

<a href="/products">⬅ Volver a productos</a>

<br><br>

@php $total = 0; @endphp

@forelse($cart as $id => $item)
    <div class="item">
        <strong>{{ $item['name'] }}</strong><br>
        ${{ $item['price'] }} x {{ $item['quantity'] }}

        <br><br>

        <a class="btn delete" href="{{ route('cart.remove', $id) }}">
            ❌ Eliminar
        </a>
    </div>

    @php $total += $item['price'] * $item['quantity']; @endphp
@empty
    <p>El carrito está vacío</p>
@endforelse

<h2>Total: ${{ $total }}</h2>

<!--  BOTÓN DE COMPRA -->
@if($total > 0)
    <a class="btn buy" href="{{ route('cart.checkout') }}">
        💳 Comprar
    </a>
@endif

</body>
</html>