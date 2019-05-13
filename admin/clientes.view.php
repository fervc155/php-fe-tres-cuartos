

<?php require 'header.php'; ?>


<section class="container">
	<div class="rowr">
		<div class="col-auto">
			<h1>clientes</h1>
		</div>
	</div>
</section>
<div class="container">
	

	
	<div class="row">
		<div class="col">
			
			<table class="table table-striped">
			  <thead>
			    <tr>
			      <th scope="col">ID</th>
			      <th scope="col">Nombre</th>

			      <th scope="col">Correo</th>

			      <th scope="col">Telefono</th>

			      <th scope="col">Opciones</th>
			    </tr>
			  </thead>
			  <tbody>


			  	
			  	<?php foreach ($clientes as $cliente): ?>

			  		
			  		
			    <tr>
			      <th scope="row"><?php  echo $cliente['id_cliente']; ?></th>
			      <td><?php echo $cliente['nombre'] ?></td>
			   		<td><?php echo $cliente['correo'] ?></td>
  			        <td><?php echo $cliente['telefono'] ?></td>


			      <td><a href="eliminar.php?id=<?php  echo $cliente['id_cliente']; ?>&tipo=cliente" class="btn btn-primary ">Eliminar</a></td>
			    </tr>

			  	<?php endforeach ?>
			  </tbody>
			</table>
		</div>
	</div>
</div>