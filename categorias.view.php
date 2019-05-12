



<?php require 'navegacion.php' ?>

<title>Categorias</title>


<section class="container text-center">

	<div class="row">

		<div class="col">

			<h2>-- Categorias <i class="fa fa-list"></i> --</h2>

		</div>

	</div>

</section>

<div class="container">
	<div class="row">
		<div class="col">
						

			<div class="navbar navbar-light">
				
			<ul class="nav text-capitalize">


				<?php $i=0; foreach ($categorias as $categoria ): ?>
					
			  <li class="nav-item <?php  if($i==0){echo 'active';} ?> "><a class="nav-link" data-toggle="tab" href="#<?php if($i==0){echo 'home';}else{ echo 'menu'.$i;} $i++; ?>"><?php echo $categoria['nombre']; ?></a></li>
			<?php endforeach ?>
			

			</ul>
			</div>

			<div class="tab-content tab-contenido">
				<?php $i=0; $categorias=ObtenerCategorias($conexion); foreach ($categorias as $categoria ): ?>

					<div id="<?php if($i==0){echo 'home';}else{ echo 'menu'.$i;}  ?>" class="tab-pane fade in <?php  if($i==0){echo 'active';} $i++; ?>">

				  		
						<div class="container contenedor-productos">

							<div class="row">

								<div class="col-lg-12">

									<div class="row">
										
									
										<div class="card-columns">

											<?php  $productos=ObtenerProductosPorCategoria($categoria['nombre'],$conexion); foreach ($productos as $producto): ?>

												
												
												<div class="card mb-5">
														
														
													<img src="productos/<?php echo $producto['id_producto'];  ?>.jpg" class="img-fluid card-img-top">

													<div class="card-body ">
														
											

														<h3 class="card-title"><?php echo $producto['nombre']; ?></h3>

														<h4 class="card-precio">$<?php echo $producto['precio']; ?></h4>

														<a href="single.php?id=<?php echo $producto['id_producto'];  ?>" class="btn btn-block btn-primary">Ver producto</a>

													</div>

													
												</div>

											<?php endforeach ?>
										</div>
									</div>
								</div>
							</div>
						</div>

				  	</div>


			  	<?php endforeach ?>

			</div>
		</div>
	</div>
</div>




<?php require 'footer.php'; ?>