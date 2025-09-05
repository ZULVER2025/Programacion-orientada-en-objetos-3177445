<?php
//clase: molde para crear mas objetos

class carro{
    //atributos o propiedades (variables)
    public  $color ='rojo';
    public  $marca ='ferrari';
    public  $modelo = 'aventador';
    public  $velocidad = 500;
    public  $cabellaje =300;
    public  $puestos = 2; 
}

//crear un objeto / instanciar la clase
$carroEspecial = new carro();

var_dump($carroEspecial);