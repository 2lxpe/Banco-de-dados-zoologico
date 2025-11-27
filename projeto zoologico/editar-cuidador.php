<h1>Editar Cuidador</h1>
<?php
	$sql = "SELECT * FROM cuidador WHERE id_cuidador=" . $_REQUEST['id_cuidador'];

	$res = $conn->query($sql);

	$row = $res->fetch_object();
?>
<form action="?page=salvar-cuidador" method="POST">
	<input type="hidden" name="acao" value="editar">
	<input type="hidden" name="id_cuidador" value="<?php print $row->id_cuidador; ?>">
	
	<div class="mb-3">	
		<label>Nome
			<input type="text" name="nome_cuidador" class="form-control" value="<?php print $row->nome_cuidador; ?>">	
		</label>
	</div>
	
	<div class="mb-3">
		<label>CPF
			<input type="text" name="cpf_cuidador" class="form-control" value="<?php print $row->cpf_cuidador; ?>">
		</label>
	</div>
	
	<div class="mb-3">
		<label>E-mail
			<input type="email" name="email_cuidador" class="form-control" value="<?php print $row->email_cuidador; ?>">
		</label>
	</div>
	
	<div class="mb-3">
		<label>Especialidade
			<input type="text" name="especialidade_cuidador" class="form-control" value="<?php print $row->especialidade_cuidador; ?>">
		</label>	
	</div>
	
	<div class="mb-3">
		<button type="submit" class="btn btn-primary">Enviar</button>
	</div>			
</form>