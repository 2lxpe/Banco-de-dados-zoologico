<h1>Listar Animais</h1>
<?php
	$sql = "SELECT * FROM animal AS an
			INNER JOIN cuidador AS cu ON an.cuidador_id_cuidador = cu.id_cuidador";

	$res = $conn->query($sql);

	$qtd = $res->num_rows;

	if($qtd > 0){
		print "<p>Encontrou <b>$qtd</b> resultado(s)</p>";
		print "<table class='table table bordered table-striped table-hover'>";
		print "<tr>";
		print "<th>#</th>";
		print "<th>Cuidador</th>"; // Mostra o nome do cuidador
		print "<th>Nome do Animal</th>";
		print "<th>Espécie</th>";
		print "<th>Idade</th>";
		print "<th>Peso</th>";
		print "<th>Ações</th>";						
		print "</tr>";
		while ( $row = $res->fetch_object() ){
			print "<tr>";
			print "<td>{$row->id_animal}</td>";
			print "<td>{$row->nome_cuidador}</td>"; // Vem da tabela cuidador pelo JOIN
			print "<td>{$row->nome_animal}</td>";
			print "<td>{$row->especie_animal}</td>";
			print "<td>{$row->idade_animal}</td>";
			print "<td>{$row->peso_animal}</td>";
			print "<td>
					<button class='btn btn-success' onclick=\"location.href='?page=editar-animal&id_animal={$row->id_animal}';\">Editar</button>

					<button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar-animal&acao=excluir&id_animal={$row->id_animal}';}else{false;}\">
					Excluir</button>
			</td>";
			print "</tr>";
		}
		print "</table>";
	}else{
		print "<p>Não encontrou resultados.</p>";
	}
?>