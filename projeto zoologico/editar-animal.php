<h1>Editar Animal</h1>
<?php
	$sql = "SELECT * FROM animal WHERE id_animal=" . $_REQUEST['id_animal'];

	$res = $conn->query($sql);

	$row = $res->fetch_object();
?>
<form action="?page=salvar-animal" method="POST">
	<input type="hidden" name="acao" value="editar">
	<input type="hidden" name="id_animal" value="<?php print $row->id_animal; ?>">
	
	<div class="mb-3">
		<label>Cuidador
			<select name="cuidador_id_cuidador" class="form-control">
				<option>-= Escolha -=</option>
				<?php
					$sql_1 = "SELECT * FROM cuidador";
					$res_1 = $conn->query($sql_1);
					$qtd_1 = $res_1->num_rows;
					
					if($qtd_1 > 0){
						while($row_1 = $res_1->fetch_object()){
							if($row->cuidador_id_cuidador == $row_1->id_cuidador){
								print "<option value='{$row_1->id_cuidador}' selected>{$row_1->nome_cuidador}</option>";
							}else{
								print "<option value='{$row_1->id_cuidador}'>{$row_1->nome_cuidador}</option>";	
							}
						}
					}else{
						print "<option>Não há cuidadores cadastrados</option>";
					}
				?>		
			</select>
		</label>
	</div>

	<div class="mb-3">	
		<label>Nome do Animal
			<input type="text" name="nome_animal" class="form-control" value="<?php print $row->nome_animal; ?>">	
		</label>
	</div>
	
	<div class="mb-3">
		<label>Espécie
			<input type="text" name="especie_animal" class="form-control" value="<?php print $row->especie_animal; ?>">
		</label>
	</div>
	
	<div class="mb-3">
		<label>Idade
			<input type="text" name="idade_animal" class="form-control" value="<?php print $row->idade_animal; ?>">
		</label>
	</div>
	
	<div class="mb-3">
		<label>Peso
			<input type="text" name="peso_animal" class="form-control" value="<?php print $row->peso_animal; ?>">
		</label>	
	</div>
	
	<div class="mb-3">
		<button type="submit" class="btn btn-primary">Enviar</button>
	</div>			
</form>