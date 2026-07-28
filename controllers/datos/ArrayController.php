<?php
    class ArrayIndexado
    {

        private $datos = [];
        private $length = 0;
        public function agregar(int $item)
        {
           $this->datos[] = $item;
           $this->length++;
        }


        public function buscarPorIndice(int $indice)
        {
            
            $result = $this->datos[$indice] ?? null;
            
            return $result;
        }

        public function buscar($elm)
        {
            // Código aquí
            return array_search($elm, $this->datos, true);
        }

        public function eliminar($indice)
        {
            // Código aquí
            if(isset($this->datos[$indice])){
                unset($this->datos[$indice]);
                $this->datos = array_values($this->datos);
                $this->length = count($this->datos);
                return $this->datos;
            }

            return false;
        }

        public function obtenerDatos()
        {
            // Código aquí
            return $this->datos;
        }

        public function longitud()
        {
            $long = $this->length;
            return $long;
        }



    
}


