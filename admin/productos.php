<?php 



	require '../DB.php';



	$conexion = conexion();



	$productos = ObtenerProductos($conexion);





require 'productos.view.php'; 


?>









<?php require 'footer.php' ?>