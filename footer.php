
<?php 

	if (!isset($conexion))
	{
		require 'DB.php';
		$conexion= conexion();
	}

 ?>

<footer class="footer-superior">
	<div class="container">
		<div class="row justify-content-center">
			
		<div class="col-12 col-md-6 col-lg-4 navbar">
		<ul class=" list-unstyled navbar-brand">
			<?php $categorias = ObtenerCategorias($conexion); foreach($categorias as $categoria): ?>
				
			<li class="nav-item text-capitalize"><a href="tienda.php?categoria=<?php echo $categoria['nombre']; ?>" class="nav-link"><?php echo $categoria['nombre']; ?></a></li>
			<?php endforeach ?>
			
		</ul>
				
		</div>

		<div class="col-12 col-md-6 col-lg-4 navbar">
		<ul class="list-unstyled  navbar-brand ">
			<li class="nav-item"><a href="#" class="nav-link"><i class="fab fa-facebook"></i>Facebook </a></li>
			<li class="nav-item"><a href="#" class="nav-link"><i class="fab fa-twitter"></i>Twitter</a></li>
			<li class="nav-item"><a href="#" class="nav-link"><i class="fab fa-twitter"></i>Youtube</a></li>
			
		</ul>
				
		</div>

		<div class="col-12 col-md-6 col-lg-4 flex-last">
		
			<h3 class="text-center mb-2">Buscar</h3>

			<?php require 'buscar.php'; ?>
		</div>
	</div>
</footer>

<footer class="footer">
	<div class="row justify-content-center align-items-center">
		
		<p class="col-auto lead text-light text-center">Camisas la charreria texto de relleno 323 332 3233  las  pintas | Todos los derechos reservados</p>
		<p class="col-auto"><a href="admin/login.php" style="color: white !important">Admin</a></p>
	</div>
	</div>



</footer>

	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<script type="text/javascript" src="js/jquery.js"></script>
	<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>


</body>
</html>