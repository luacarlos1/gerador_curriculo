<?php
// gerar.php
function esc($v){ return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$nome = esc($_POST['nome'] ?? '');
$data_nascimento = esc($_POST['data_nascimento'] ?? '');
$idade = esc($_POST['idade'] ?? '');
$email = esc($_POST['email'] ?? '');
$telefone = esc($_POST['telefone'] ?? '');
$formacao = nl2br(esc($_POST['formacao'] ?? ''));

// Arrays
$experiencias = $_POST['experiencia'] ?? [];
$experiencia_desc = $_POST['experiencia_desc'] ?? [];
$referencias = $_POST['referencia'] ?? [];
$referencias_contato = $_POST['referencia_contato'] ?? '';

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Currículo - <?= $nome ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body{ padding:20px; font-family:Arial,Helvetica,sans-serif;}
  .cv{ max-width:800px; margin:auto; background:#fff; padding:20px; border-radius:6px; box-shadow:0 0 4px rgba(0,0,0,.1);}
  h1{ font-size:28px; margin-bottom:0;}
  .small{ font-size:14px; color:#555; }
</style>
</head>
<body class="bg-light">
  <div class="cv">
    <div class="d-flex justify-content-between">
      <div>
        <h1><?= $nome ?></h1>
        <p class="small"><?= $email ?> | <?= $telefone ?> | <?= $idade ?> anos</p>
      </div>
      <div><button class="btn btn-primary" onclick="window.print()">Imprimir / Baixar</button></div>
    </div>

    <hr>
    <h5>Formação</h5>
    <p><?= $formacao ?></p>

    <h5>Experiências</h5>
    <ul>
    <?php
      for($i=0;$i<count($experiencias);$i++){
        $exp = htmlspecialchars($experiencias[$i]);
        $desc = htmlspecialchars($experiencia_desc[$i] ?? '');
        echo "<li><strong>{$exp}</strong><br><small>{$desc}</small></li>";
      }
    ?>
    </ul>

    <h5>Referências</h5>
    <ul>
    <?php
      for($i=0;$i<count($referencias);$i++){
        $r = htmlspecialchars($referencias[$i]);
        $c = htmlspecialchars($referencias_contato[$i] ?? '');
        echo "<li>{$r} - {$c}</li>";
      }
    ?>
    </ul>
  </div>
</body>
</html>
