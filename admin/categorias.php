
<?php




	require '../DB.php';



	$conexion = conexion();



	$categorias = ObtenerCategorias($conexion);














 require 'categorias.view.php'; ?>






