<?php

class transporte
{
    public string $carro;
    public string $moto;
    public string $avion;
    public string $bicicleta;
    public string $helicoptero;


    public function __construct(string $carro, string $moto, string $avion, string $bicicleta, string $helicoptero)
    {
        $this->carro = $carro;
        $this->moto = $moto;
        $this->avion = $avion;
        $this->bicicleta = $bicicleta;
        $this->helicoptero = $helicoptero;
    }


    public function avanzar()
    {
        echo " hoy mi  " . $this->moto . " si quiere avanzar";
    }

    public function parar()
    {
        echo "\n mi" . $this->carro . " esta detenido y no quiere avanazar, me voy a ir en mi . $this->bicicleta .";
    }

    public function encender()
    {
        echo "\n porfin pude encender mi" . $this->helicoptero . " para ir a pasear ";
    }
}


$objeto1 = new transporte("audi", "pequeña", "rojo", "dulce", "colombia");
$objeto1->avanzar();
$objeto1->parar();

$objeto2 = new transporte("toyota", "mediano", "amarillo", "dulce", "veneluela");
$objeto1->avanzar();
$objeto1->parar();

$objeto3 = new transporte("bmw", "grande", "amarillo", "agria", "ecuador");
$objeto1->avanzar();
$objeto1->parar();


