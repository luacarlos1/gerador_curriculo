<?php
// index.php
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Gerador de Currículo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">GeradorCurrículo</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#">Início</a></li>
          <li class="nav-item"><a class="nav-link" href="#form">Gerar Currículo</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Sobre</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <h1 class="mb-4 text-center">Gerador de Currículos</h1>

    <div class="row">
      <div class="col-md-7">
        <form id="form-curriculo" action="gerar.php" method="POST" target="_blank">
          <!-- Dados Pessoais -->
          <div class="mb-3">
            <label class="form-label">Nome Completo</label>
            <input type="text" name="nome" class="form-control" required>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Data de Nascimento</label>
              <input type="date" name="data_nascimento" id="data_nascimento" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label>Idade</label>
              <input type="text" name="idade" id="idade" class="form-control" readonly>
            </div>
          </div>

          <div class="mb-3">
            <label>E-mail</label>
            <input type="email" name="email" class="form-control">
          </div>

          <div class="mb-3">
            <label>Telefone</label>
            <input type="text" name="telefone" class="form-control">
          </div>

          <!-- Formação -->
          <div class="mb-3">
            <label>Formação</label>
            <textarea name="formacao" class="form-control" rows="2"></textarea>
          </div>

          <!-- Experiências dinâmicas -->
          <div id="experiencias_section" class="mb-3">
            <label class="form-label">Experiências Profissionais</label>
            <div id="experiencias_container"></div>
            <button type="button" id="add-experiencia" class="btn btn-sm btn-outline-success mt-2">+ Adicionar Experiência</button>
          </div>

          <!-- Referências dinâmicas -->
          <div id="referencias_section" class="mb-3">
            <label class="form-label">Referências Pessoais</label>
            <div id="referencias_container"></div>
            <button type="button" id="add-referencia" class="btn btn-sm btn-outline-success mt-2">+ Adicionar Referência</button>
          </div>

          <button type="submit" class="btn btn-primary">Gerar Currículo</button>
        </form>
      </div>

      <div class="col-md-5">
        <h5>Pré-visualização</h5>
        <div id="preview" class="p-3 bg-white shadow-sm">
          <p class="text-muted">A pré-visualização aparecerá aqui conforme você preenche o formulário.</p>
        </div>
      </div>
    </div>
  </main>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
