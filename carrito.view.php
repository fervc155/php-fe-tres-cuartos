
<?php require 'navegacion.php' ?>


<TITLE>Carrito</TITLE>



<section class="container">
	<div class="row">
		<div class="col text-center">
			<h2>-- Carrito <i class="fas fa-shopping-cart"></i> --</h2>
		</div>
	</div>
</section>

<div class="container">

	<?php if (count($GLOBALS['carrito'])==0): ?>
		

		<?php foreach ($GLOBALS['carrito'] as $carrito) :?>	
		<div class="row carrito-row">
			<div class="col">
				<img width="25%" src="img/productos/<?php echo $carrito['id_producto']; ?>.jpg">

			</div>
			<div class="col">
				<p>Titulo: <?php echo $carrito['titulo']; ?></p>
				<p>Precio: <?php $carrito['precio'] ?></p>
				

			</div>
			<div class="col">
				<a href="eliminarDeCarrito.php" class="btn btn-secondary">Eliminar</a>

				

			</div>
		</div>


		<?php endforeach ?>
					<div class="row mt-5 justify-content-end">
				<div class="col-4 ">

					<a href="single.php" class="mb-3 btn btn-secondary btn-block">Ordenar <i class="fas fa-money-check"></i></a>
					<a href="vaciarcarrito.php" class=" btn btn-block btn-primary">Vaciar Carrito <i class="fas fa-times"></i></a>

				</div>

			</div>

	<?php else: ?>
	<div class="row ">
		<div class="col">
			<div class="alert alert-warning"> No hay productos En el carrito</div>
		</div>
	</div>
	<?php endif ?>


</div>
<?php require 'footer.php'; ?>