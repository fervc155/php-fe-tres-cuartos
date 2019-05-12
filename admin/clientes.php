<?php 



	require '../DB.php';



	$conexion = conexion();



	$clientes = ObtenerClientes($conexion);







require 'clientes.view.php'; 


?>









<?php require 'footer.php' ?>