<h1>Listar Cuidador</h1>
<?php
	$sql = "SELECT * FROM cuidador";

	$res = $conn->query($sql);

	$qtd = $res->num_rows;

	if($qtd > 0){
		print "<p>Encontrou <b>$qtd</b> resultado(s)</p>";
		print "<table class='table table bordered table-striped table-hover'>";
		print "<tr>";
		print "<th>#</th>";
		print "<th>Nome</th>";
		print "<th>CPF</th>";
		print "<th>E-mail</th>";
		print "<th>Especialidade</th>";
		print "<th>Ações</th>";						
		print "</tr>";
		while ( $row = $res->fetch_object() ){
			print "<tr>";
			print "<td>{$row->id_cuidador}</td>";
			print "<td>{$row->nome_cuidador}</td>";
			print "<td>{$row->cpf_cuidador}</td>";
			print "<td>{$row->email_cuidador}</td>";
			print "<td>{$row->especialidade_cuidador}</td>";
			print "<td>
					<button class='btn btn-success' onclick=\"location.href='?page=editar-cuidador&id_cuidador={$row->id_cuidador}';\">Editar</button>

					<button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar-cuidador&acao=excluir&id_cuidador={$row->id_cuidador}';}else{false;}\">
					Excluir</button>
			</td>";
			print "</tr>";
		}
		print "</table>";
	}else{
		print "<p>Não encontrou resultados.</p>";
	}
?>