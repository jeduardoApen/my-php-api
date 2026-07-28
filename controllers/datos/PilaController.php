<?php
    class PilaController
    {
        private $elementos = [];
        private $capacidad = 0;

        public function __construct(int $capacidad)
        {
            $this->capacidad = $capacidad;
        }

        public function contar()
        {
            // Código aquí
            return count($this->elementos);
        }

        public function obtenerPila()
        {
            // Código aquí
            return $this->elementos;
        }


        public function agregar($dato)
        {
            // Código aquí
            if($this->capacidad >  0 && $this->contar() >= $this->capacidad ){

                throw new OverflowException('La pila esta llena');
            }

            $this->elementos[] = $dato;

            return $this->obtenerPila();
        }

        public function estaVacia()
        {
            // Código aquí
            return empty($this->elementos);
        }
    }