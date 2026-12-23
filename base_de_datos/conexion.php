<?php

class Conectar{
    public static function conexion(){
		
		$servidor = 'localhost';
		$usuario = 'u1dk5amqflrts';
		$contraseña = 'Drhinf00@1';
        $conexion = new mysqli($servidor, $usuario, $contraseña);
        return $conexion;
    }
}
