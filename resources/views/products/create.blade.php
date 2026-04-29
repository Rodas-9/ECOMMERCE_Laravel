<h1>Crear producto</h1>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="Nombre"><br>

    <textarea name="description" placeholder="Descripción"></textarea><br>

    <input type="number" name="price" placeholder="Precio"><br>

    <input type="number" name="stock" placeholder="Stock"><br>

    <input type="file" name="image"><br>

    <button type="submit">Guardar</button>
</form>
