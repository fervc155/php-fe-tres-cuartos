
<?php require 'navegacion.php' ?>


<TITLE><?php echo $producto['nombre']; ?></TITLE>

<br>
<br>



<div class="container single">
	<div class="row">
		<div class="col-12 col-md-6">
			<img class="thumb-completo" src="productos/<?php echo $producto['id_producto']; ?>.jpg">

		</div>
		<div class="col-12 col-md-6 mt-5 ">

			<h2 class="titulo"><?php echo $producto['nombre']; ?></h2>
			<h3 class="precio">$<?php echo $producto['precio']; ?></h3>
			<h5 class="categoria"><a href="categorias.php">Categoria: <?php echo $producto['categoria']; ?></a></h5>
			<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
			tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
			quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
			consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
			cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
			proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

		</div>
	</div>


			<div class="row justify-content-end">

			
				<div class="col-12 mt-4 col-lg-4">
					
					<a href="carrito.php?id=<?php echo $producto['id_producto']; ?>" class="btn btn-block btn-secondary">Carrito  <i class="fas fa-shopping-cart"></i></a>
				
					<a href="single.php" class="btn btn-block btn-primary">Ordenar  <i class="fas fa-money-check"></i></a>
				</div>

			</div>

</div>
<?php require 'footer.php'; ?>