<?php 



	require '../DB.php';



	$conexion = conexion();



	$usuarios = ObtenerUsuarios($conexion);





require 'usuarios.view.php'; 


?>









<?php require 'footer.php' ?>