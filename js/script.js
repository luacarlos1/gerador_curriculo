// js/script.js

// Calcular idade automaticamente
$('#data_nascimento').on('change', function() {
  const nasc = new Date(this.value);
  const hoje = new Date();
  let idade = hoje.getFullYear() - nasc.getFullYear();
  const m = hoje.getMonth() - nasc.getMonth();
  if (m < 0 || (m === 0 && hoje.getDate() < nasc.getDate())) {
    idade--;
  }
  $('#idade').val(idade);
  updatePreview();
});

// Função para criar um bloco de experiência
function novoBlocoExperiencia() {
  return `
    <div class="mb-2 experiencia-item">
      <input type="text" name="experiencia[]" class="form-control mb-1" placeholder="Cargo / Empresa / Período">
      <textarea name="experiencia_desc[]" class="form-control" rows="2" placeholder="Descrição (atividades)"></textarea>
      <button type="button" class="btn btn-sm btn-danger mt-1 remover-experiencia">Remover</button>
      <hr>
    </div>
  `;
}

// Função para criar bloco de referência
function novoBlocoReferencia() {
  return `
    <div class="mb-2 referencia-item">
      <input type="text" name="referencia[]" class="form-control mb-1" placeholder="Nome da referência">
      <input type="text" name="referencia_contato[]" class="form-control" placeholder="Contato (telefone/email)">
      <button type="button" class="btn btn-sm btn-danger mt-1 remover-referencia">Remover</button>
      <hr>
    </div>
  `;
}

$('#add-experiencia').on('click', function() {
  $('#experiencias_container').append(novoBlocoExperiencia());
});

$('#add-referencia').on('click', function() {
  $('#referencias_container').append(novoBlocoReferencia());
});

// Remover blocos (delegação)
$(document).on('click', '.remover-experiencia', function() {
  $(this).closest('.experiencia-item').remove();
});

$(document).on('click', '.remover-referencia', function() {
  $(this).closest('.referencia-item').remove();
});

// Atualizar pré-visualização (simples)
function updatePreview() {
  let nome = $('input[name="nome"]').val() || 'Seu Nome';
  let email = $('input[name="email"]').val() || '';
  let telefone = $('input[name="telefone"]').val() || '';
  let idade = $('#idade').val() || '';
  let formacao = $('textarea[name="formacao"]').val() || '';
  let html = `<h4>${nome}</h4><p>${email} | ${telefone} | ${idade} anos</p><h6>Formação</h6><p>${formacao}</p>`;
  $('#preview').html(html);
}

// Atualizar preview em tempo real para alguns campos
$('input[name="nome"], input[name="email"], input[name="telefone"], textarea[name="formacao"]').on('input', updatePreview);
