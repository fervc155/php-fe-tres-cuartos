

<?php require 'header.php'; ?>



<section class="container">
	<div class="row">
		<div class="col-auto">
			<h1>productos</h1>
		</div>
	</div>
</section>
<div class="container">
	
	<div>
		
		<a class="btn btn-primary white btn-agregar" href="nuevoproducto.php">Agregar Nuevo</a>
	</div>

	
	<div class="row">
		<div class="col">
			
			<table class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">ID</th>
			      <th scope="col">Nombre</th>
			      <th scope="col">Categoria</th>
			      <th scope="col">Talla</th>
			      <th scope="col">Precio</th>
			      <th scope="col">Opciones</th>
			    </tr>
			  </thead>
			  <tbody>
			

			  	<?php foreach ($productos as $producto): ?>
			  		
			    <tr>
			      <th scope="row"><?php echo $producto['id_producto'] ?></th>
			      <td><?php echo $producto['nombre'] ?></td>
			      <td><?php echo $producto['categoria'] ?></td>
			      <td><?php echo $producto['talla'] ?></td>
			      <td><?php echo $producto['precio'] ?></td>
			      <td><a href="eliminar.php?id=<?php  echo $producto['id_producto']; ?>&tipo=producto" class="btn btn-primary">Eliminar</a></td>
			    </tr>

			  	<?php endforeach ?>
			  </tbody>
			</table>
		</div>
	</div>
</div>