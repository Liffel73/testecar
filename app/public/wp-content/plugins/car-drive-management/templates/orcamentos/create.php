<?php if (!defined('ABSPATH')) exit; ?>
<div class="page-content">
  <div class="page-header">
    <h1>Novo Orçamento</h1>
    <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" class="btn btn-secondary">← Voltar</a>
  </div>
  <div class="card">
    <div class="card-body">
      <form id="orcamento-form">
        <div class="form-row">
          <div class="form-group">
            <label>Cliente</label>
            <input type="text" name="cliente_nome" class="form-control" required />
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
              <option value="rascunho">Rascunho</option>
              <option value="enviado">Enviado</option>
              <option value="aprovado">Aprovado</option>
              <option value="rejeitado">Rejeitado</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Origem</label>
          <textarea name="origem" class="form-control" rows="2"></textarea>
        </div>
        <div class="form-group">
          <label>Destino</label>
          <textarea name="destino" class="form-control" rows="2"></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Distância (km)</label>
            <input type="number" step="0.01" name="distancia_km" class="form-control" />
          </div>
          <div class="form-group">
            <label>Tempo Estimado (min)</label>
            <input type="number" name="tempo_estimado" class="form-control" />
          </div>
        </div>
        <hr />
        <h3>Itens</h3>
        <div id="itens-container"></div>
        <button type="button" class="btn btn-secondary" id="add-item">+ Adicionar item</button>
        <div class="form-row" style="margin-top:16px">
          <div class="form-group">
            <label>Total</label>
            <input type="text" id="valor_total" class="form-control" readonly />
          </div>
        </div>
        <div style="margin-top:16px">
          <button class="btn btn-primary" type="submit">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
jQuery(function($){
  const $itens = $('#itens-container');
  function row(i){
    return $(
      `<div class="form-row item-row" data-i="${i}">
        <div class="form-group" style="flex:2">
          <label>Descrição</label>
          <input type="text" class="form-control descricao" />
        </div>
        <div class="form-group" style="flex:1">
          <label>Qtd</label>
          <input type="number" step="0.01" class="form-control qtd" value="1" />
        </div>
        <div class="form-group" style="flex:1">
          <label>Preço Unit.</label>
          <input type="number" step="0.01" class="form-control preco" value="0" />
        </div>
        <div class="form-group" style="flex:1">
          <label>Total</label>
          <input type="text" class="form-control total" readonly />
        </div>
        <div class="form-group" style="align-self:flex-end">
          <button type="button" class="btn btn-danger remove">Excluir</button>
        </div>
      </div>`
    );
  }
  function recalc(){
    let soma = 0;
    $itens.find('.item-row').each(function(){
      const qtd = parseFloat($(this).find('.qtd').val()||0);
      const preco = parseFloat($(this).find('.preco').val()||0);
      const total = qtd*preco;
      $(this).find('.total').val(total.toFixed(2));
      soma += total;
    });
    $('#valor_total').val('R$ '+soma.toFixed(2).replace('.',','));
    return soma;
  }
  $('#add-item').on('click',function(){
    const i = $itens.find('.item-row').length+1;
    const $r = row(i); $itens.append($r); recalc();
  });
  $itens.on('input','.qtd,.preco',recalc);
  $itens.on('click','.remove',function(){ $(this).closest('.item-row').remove(); recalc(); });
  $('#orcamento-form').on('submit',function(e){
    e.preventDefault();
    const itens=[];
    $itens.find('.item-row').each(function(){
      itens.push({
        descricao: $(this).find('.descricao').val(),
        quantidade: parseFloat($(this).find('.qtd').val()||0),
        preco_unit: parseFloat($(this).find('.preco').val()||0),
        total: parseFloat($(this).find('.total').val().replace(',','.')||0)
      });
    });
    const fd={
      action:'car_drive_save_orcamento',
      nonce: window.carDriveAjax?.nonce || 'test',
      cliente_nome: $('input[name="cliente_nome"]').val(),
      status: $('select[name="status"]').val(),
      origem: $('textarea[name="origem"]').val(),
      destino: $('textarea[name="destino"]').val(),
      distancia_km: $('input[name="distancia_km"]').val(),
      tempo_estimado: $('input[name="tempo_estimado"]').val(),
      valor_total: recalc(),
      itens: JSON.stringify(itens)
    };
    $.post(window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php', fd, function(r){
      if(r?.success){ window.location.href = '<?php echo home_url('/car-drive/orcamentos'); ?>'; }
      else { alert('Erro ao salvar: '+(r?.data||'desconhecido')); }
    });
  });
});
</script>
<div class="car-drive-orcamento-create">
    <div class="page-header">
        <h1>Novo Orçamento</h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <div class="content-wrapper">
        <form id="orcamento-create-form" class="form-large">
            <div class="form-section">
                <h3>Dados do Cliente</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="cliente-nome">Nome do Cliente *</label>
                        <input type="text" id="cliente-nome" name="cliente_nome" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="cliente-email">Email</label>
                        <input type="email" id="cliente-email" name="cliente_email" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="cliente-telefone">Telefone</label>
                        <input type="text" id="cliente-telefone" name="cliente_telefone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="cliente-cpf">CPF/CNPJ</label>
                        <input type="text" id="cliente-cpf" name="cliente_cpf" class="form-control">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Itens do Orçamento</h3>
                <div id="orcamento-items">
                    <div class="orcamento-item">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Descrição *</label>
                                <input type="text" name="items[0][descricao]" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Quantidade *</label>
                                <input type="number" name="items[0][quantidade]" class="form-control" min="1" value="1" required>
                            </div>
                            <div class="form-group">
                                <label>Valor Unitário *</label>
                                <input type="number" name="items[0][valor_unitario]" class="form-control" step="0.01" required>
                            </div>
                            <div class="form-group">
                                <label>Valor Total</label>
                                <input type="text" name="items[0][valor_total]" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-outline" onclick="addOrcamentoItem()">
                    <i class="icon-plus"></i> Adicionar Item
                </button>
            </div>

            <div class="form-section">
                <h3>Resumo</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="subtotal">Subtotal</label>
                        <input type="text" id="subtotal" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="desconto">Desconto (%)</label>
                        <input type="number" id="desconto" name="desconto" class="form-control" min="0" max="100" value="0" step="0.01">
                    </div>
                    <div class="form-group">
                        <label for="valor-total">Valor Total</label>
                        <input type="text" id="valor-total" name="valor_total" class="form-control" readonly>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Observações</h3>
                <div class="form-group">
                    <textarea id="observacoes" name="observacoes" class="form-control" rows="4" placeholder="Observações adicionais..."></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="icon-save"></i> Salvar Orçamento
                </button>
                <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    let itemIndex = 1;
    
    // Calcular valores dos itens
    $(document).on('input', 'input[name*="[quantidade]"], input[name*="[valor_unitario]"]', function() {
        const item = $(this).closest('.orcamento-item');
        const quantidade = parseFloat(item.find('input[name*="[quantidade]"]').val()) || 0;
        const valorUnitario = parseFloat(item.find('input[name*="[valor_unitario]"]').val()) || 0;
        const valorTotal = quantidade * valorUnitario;
        
        item.find('input[name*="[valor_total]"]').val(valorTotal.toFixed(2));
        calculateTotal();
    });
    
    // Calcular desconto
    $('#desconto').on('input', function() {
        calculateTotal();
    });
    
    // Submissão do formulário
    $('#orcamento-create-form').on('submit', function(e) {
        e.preventDefault();
        saveOrcamento();
    });
    
    // Calcular total inicial
    calculateTotal();
    
    // Definir funções no escopo global
    window.addOrcamentoItem = function() {
        const itemIndex = $('.orcamento-item').length;
        const newItem = `
            <div class="orcamento-item">
                <div class="form-row">
                    <div class="form-group">
                        <label>Descrição *</label>
                        <input type="text" name="items[${itemIndex}][descricao]" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Quantidade *</label>
                        <input type="number" name="items[${itemIndex}][quantidade]" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>Valor Unitário *</label>
                        <input type="number" name="items[${itemIndex}][valor_unitario]" class="form-control" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Valor Total</label>
                        <input type="text" name="items[${itemIndex}][valor_total]" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeOrcamentoItem(this)">
                            <i class="icon-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        $('#orcamento-items').append(newItem);
    };
    
    window.removeOrcamentoItem = function(button) {
        $(button).closest('.orcamento-item').remove();
        calculateTotal();
    };
    
    window.calculateTotal = function() {
        let subtotal = 0;
        
        $('.orcamento-item').each(function() {
            const valorTotal = parseFloat($(this).find('input[name*="[valor_total]"]').val()) || 0;
            subtotal += valorTotal;
        });
        
        const desconto = parseFloat($('#desconto').val()) || 0;
        const valorDesconto = subtotal * (desconto / 100);
        const valorTotal = subtotal - valorDesconto;
        
        $('#subtotal').val(subtotal.toFixed(2));
        $('#valor-total').val(valorTotal.toFixed(2));
    };
    
    window.saveOrcamento = function() {
        const formData = new FormData($('#orcamento-create-form')[0]);
        formData.append('action', 'car_drive_action');
        formData.append('sub_action', 'save_orcamento');
        formData.append('nonce', carDriveAjax.nonce);
        
        $.ajax({
            url: carDriveAjax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showMessage('Orçamento criado com sucesso!', 'success');
                    setTimeout(function() {
                        window.location.href = '<?php echo home_url("/car-drive/orcamentos"); ?>';
                    }, 1500);
                } else {
                    showMessage('Erro ao criar orçamento: ' + response.data, 'error');
                }
            },
            error: function() {
                showMessage('Erro ao criar orçamento', 'error');
            }
        });
    };
});
</script> 