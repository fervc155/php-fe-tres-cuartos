
<?php require 'header.php'; ?>



<section class="container">
	<div class="rowr">
		<div class="col-auto">
			<h1>Categorias</h1>
		</div>
	</div>
</section>

<div class="container">
	
	<div>
		
		<a class="btn btn-primary white btn-agregar" href="nuevacategoria.php">Agregar Nuevo</a>
	</div>

	
	<div class="row">
		<div class="col">
			
			<table class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">ID</th>
			      <th scope="col">Categoria</th>

			      <th scope="col">Opciones</th>

			    </tr>
			  </thead>
			  <tbody>


			  	
			  	<?php foreach ($categorias as $categoria): ?>

			  		
			  		
			    <tr>
			      <th scope="row"><?php  echo $categoria['id_categoria']; ?></th>
			      <td><?php echo $categoria['nombre'] ?></td>
			   		

			      <td><a href="eliminar.php?id=<?php echo $categoria['id_categoria']; ?>&tipo=categoria" class="btn btn-primary ">Eliminar</a></td>
			    </tr>

			  	<?php endforeach ?>
			  </tbody>
			</table>
		</div>
	</div>
</div>
	



<?php require 'footer.php'; ?>