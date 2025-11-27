<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zoológico</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Aventura Animal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
       
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Cuidadores
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?page=cadastrar-cuidador">Cadastrar</a></li>
            <li><a class="dropdown-item" href="?page=listar-cuidador">Listar</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Animais
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?page=cadastrar-animal">Cadastrar</a></li>
            <li><a class="dropdown-item" href="?page=listar-animal">Listar</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<div class="container mt-3">
    <div class="row">
        <div class="col">
            <?php
                //arquivo de conexão
                include('config.php');
                
                switch (@$_REQUEST['page']) {
                  
                  // --- CUIDADORES ---
                  case 'cadastrar-cuidador':
                    include('cadastrar-cuidador.php');
                    break;
                  case 'listar-cuidador';
                    include('listar-cuidador.php');
                    break;
                  case 'editar-cuidador';
                    include('editar-cuidador.php');
                    break;
                  case 'salvar-cuidador';
                    include('salvar-cuidador.php');
                    break;

                  // --- ANIMAIS ---
                  case 'cadastrar-animal':
                    include('cadastrar-animal.php');
                    break;
                  case 'listar-animal';
                    include('listar-animal.php');
                    break;
                  case 'editar-animal';
                    include('editar-animal.php');
                    break;
                  case 'salvar-animal';
                    include('salvar-animal.php');
                    break;

                  default:
                    print "<h1>Bem vindo ao sistema Aventura Animal</h1>";
                    print "<p>Escolha uma opção no menu para começar.</p>";
                }
            ?>
        </div>
    </div>  
</div>

  <script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
</body>
</html>