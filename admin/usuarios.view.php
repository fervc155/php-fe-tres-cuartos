

<?php require 'header.php'; ?>



<section class="container">
	<div class="rowr">
		<div class="col-auto">
			<h1>usuarios</h1>
		</div>
	</div>
</section>
<div class="container">
	
	<div>
		
		<a class="btn btn-primary white btn-agregar" href="nuevousuario.php">Agregar Nuevo</a>
	</div>

	
	<div class="row">
		<div class="col">
			
			<table class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">ID</th>
			      <th scope="col">Nombre</th>

			      <th scope="col">Opciones</th>
			    </tr>
			  </thead>
			  <tbody>


			  	
			  	<?php foreach ($usuarios as $usuario): ?>
			  		
			    <tr>
			      <th scope="row"><?php  echo $usuario['id_usuario']; ?></th>
			      <td><?php echo $usuario['nombre'] ?></td>
			      <td><a href="eliminar.php?id=<?php  echo $usuario['id_usuario']; ?>&tipo=usuario" class="btn btn-primary ">Eliminar</a></td>
			    </tr>

			  	<?php endforeach ?>
			  </tbody>
			</table>
		</div>
	</div>
</div>