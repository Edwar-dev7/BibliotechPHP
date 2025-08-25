<?php
require_once 'Libro.php';

class Biblioteca {
    private $libros = [];

    public function __construct($archivoJson = null) {
        if ($archivoJson && file_exists($archivoJson)) {
            $data = json_decode(file_get_contents($archivoJson), true);
            foreach ($data as $libroArr) {
                $this->libros[] = Libro::fromArray($libroArr);
            }
        }
    }

    public function agregarLibro(Libro $libro) {
        $this->libros[] = $libro;
    }

    public function buscar($termino) {
        $resultado = [];
        foreach ($this->libros as $libro) {
            if (stripos($libro->getTitulo(), $termino) !== false ||
                stripos($libro->getAutor(), $termino) !== false ||
                stripos($libro->getCategoria(), $termino) !== false) {
                $resultado[] = $libro;
            }
        }
        return $resultado;
    }

    public function listarLibros() {
        return $this->libros;
    }

    public function guardar($archivoJson) {
        $arr = [];
        foreach ($this->libros as $libro) {
            $arr[] = $libro->toArray();
        }
        file_put_contents($archivoJson, json_encode($arr, JSON_PRETTY_PRINT));
    }
}
?>
