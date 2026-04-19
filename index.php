<?php
/**
 * Sistema de gestión de una Biblioteca básica.
 * * @author Janire Sánchez Herrero
 * @version 1.0.0
 */

/**
 * Clase Libro para gestionar datos de libros.
 */
class Libro {
    /** @var string El título del libro */
    private $titulo;
    /** @var string El autor del libro */
    private $autor;

    /**
     * Constructor de la clase Libro.
     * * @param string $titulo Título de la obra.
     * @param string $autor Nombre del escritor.
     */
    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }

    /**
     * Obtiene la información formateada del libro.
     * * @return string Resumen del libro.
     */
    public function obtenerInfo() {
        return "Libro: " . $this->titulo . " escrito por " . $this->autor;
    }

    /**
    * Simula el préstamo del libro.
    * * @param string $usuario Nombre del lector.
    * @return string Mensaje de confirmación.
    */
    public function prestar($usuario) {
        return "El libro " . $this->titulo . " ha sido prestado a " . $usuario;
    }
}

