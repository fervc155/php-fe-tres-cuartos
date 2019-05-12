<?php 

	require 'functions.php';
	session_start();

	session_destroy();

	EliminarSesion();
	IrAIndex();
 ?>