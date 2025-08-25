<?php
require_once 'classes/Libro.php';
require_once 'classes/Autor.php';
require_once 'classes/Categoria.php';
require_once 'classes/Biblioteca.php';

$archivoJson = 'data/libros.json';
$biblioteca = new Biblioteca($archivoJson);

// Procesar búsqueda
$termino = $_GET['buscar'] ?? '';

// Procesar préstamo
$prestarTitulo = $_GET['prestar'] ?? '';
if ($prestarTitulo) {
    $librosAPrestar = $biblioteca->buscar($prestarTitulo);
    if (isset($librosAPrestar[0]) && $librosAPrestar[0]->prestar()) {
        $mensajePrestamo = "El libro '{$librosAPrestar[0]->getTitulo()}' ha sido prestado.";
    } else {
        $mensajePrestamo = "No se pudo prestar el libro '{$prestarTitulo}' (ya está prestado o no existe).";
    }
    $biblioteca->guardar($archivoJson);
}

// Obtener libros a mostrar
$librosAMostrar = $termino ? $biblioteca->buscar($termino) : $biblioteca->listarLibros();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bibliotech - Gestión de Libros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h1 class="mb-4">Bibliotech - Biblioteca</h1>

    <!-- Formulario de búsqueda -->
    <form method="get" class="mb-3">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por título, autor o categoría" value="<?php echo htmlspecialchars($termino); ?>">
            <button class="btn btn-primary" type="submit">Buscar</button>
        </div>
    </form>

    <!-- Mensaje de préstamo -->
    <?php if(isset($mensajePrestamo)): ?>
        <div class="alert alert-info"><?php echo $mensajePrestamo; ?></div>
    <?php endif; ?>

    <!-- Tabla de libros -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($librosAMostrar as $libro): ?>
                <tr>
                    <td><?php echo $libro->getTitulo(); ?></td>
                    <td><?php echo $libro->getAutor(); ?></td>
                    <td><?php echo $libro->getCategoria(); ?></td>
                    <td><?php echo $libro->isDisponible() ? "Disponible" : "Prestado"; ?></td>
                    <td>
                        <?php if ($libro->isDisponible()): ?>
                            <a href="?prestar=<?php echo urlencode($libro->getTitulo()); ?>" class="btn btn-sm btn-success">Prestar</a>
                        <?php else: ?>
                            <button class="btn btn-sm btn-secondary" disabled>Prestar</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
