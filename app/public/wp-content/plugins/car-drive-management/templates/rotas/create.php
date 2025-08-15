<?php
/**
 * Template: Criar/Editar Rota - Sistema Simples de Controle
 */
$rota_id = get_query_var('car_drive_id');
$is_edit = !empty($rota_id);
$rota = null;

if ($is_edit) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'car_drive_rotas';
    $rota = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $rota_id));
    
    if (!$rota) {
        wp_die('Rota não encontrada');
    }
    // Carregar paradas salvas para reidratar o formulário de edição
    $paradas_table = $wpdb->prefix . 'car_drive_paradas';
    $paradas_result = $wpdb->get_results($wpdb->prepare(
        "SELECT endereco, latitude, longitude, ordem FROM $paradas_table WHERE rota_id = %d ORDER BY ordem ASC",
        $rota_id
    ));
}
?>

<div class="car-drive-rotas">
    <div class="page-header">
        <h1><?php echo $is_edit ? 'Editar Rota' : 'Nova Rota'; ?></h1>
        <div class="page-actions">
            <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="btn btn-secondary">
                <i class="icon-arrow-left"></i> Voltar
            </a>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body">
            <form id="rota-form" class="car-drive-form">
                <?php if ($is_edit): ?>
                    <input type="hidden" name="id" value="<?php echo $rota->id; ?>">
                <?php endif; ?>
                
                <!-- Seção 1: Endereços -->
                <div class="form-section">
                    <h3>📍 Endereços da Rota</h3>
                    
                    <div class="endereco-group">
                        <div class="endereco-card origem-card">
                            <h4>🟢 Local de Saída</h4>
                            <div class="form-group">
                                <label for="origem_busca">Buscar endereço ou CEP</label>
                                <div class="input-group">
                                    <input type="text" id="origem_busca" class="form-control" 
                                           placeholder="Digite nome da rua, número ou CEP...">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="origem">Endereço de saída *</label>
                                <textarea id="origem" name="origem" class="form-control" rows="2" required
                                          placeholder="Endereço completo será preenchido automaticamente"><?php echo $is_edit ? esc_textarea($rota->origem) : ''; ?></textarea>
                                 <!-- Dados estruturados da origem -->
                                 <input type="hidden" id="origem_formatted" name="origem_formatted" value="">
                                 <input type="hidden" id="origem_lat" name="origem_lat" value="">
                                 <input type="hidden" id="origem_lng" name="origem_lng" value="">
                            </div>
                        </div>
                        
                        <div class="endereco-divider">→</div>
                        
                        <div class="endereco-card destino-card">
                            <h4>🔴 Local de Chegada</h4>
                            <div class="form-group">
                                <label for="destino_busca">Buscar endereço ou CEP</label>
                                <div class="input-group">
                                    <input type="text" id="destino_busca" class="form-control" 
                                           placeholder="Digite nome da rua, número ou CEP...">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="destino">Endereço de chegada *</label>
                                <textarea id="destino" name="destino" class="form-control" rows="2" required
                                          placeholder="Endereço completo será preenchido automaticamente"><?php echo $is_edit ? esc_textarea($rota->destino) : ''; ?></textarea>
                                 <!-- Dados estruturados do destino -->
                                 <input type="hidden" id="destino_formatted" name="destino_formatted" value="">
                                 <input type="hidden" id="destino_lat" name="destino_lat" value="">
                                 <input type="hidden" id="destino_lng" name="destino_lng" value="">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Paradas intermediárias -->
                    <div class="form-group paradas-block">
                        <h4 style="margin: 0 0 0.5rem 0;">🛑 Paradas no Caminho (opcional)</h4>
                        <div id="paradas-container" class="paradas-container"></div>
                        <button type="button" id="btn-add-parada" class="btn btn-secondary" style="margin-top:.5rem;">➕ Adicionar parada</button>
                        <input type="hidden" id="paradas_json" name="paradas_json" value="[]">
                    </div>

                    <div class="maps-preview" style="display: none;">
                        <div class="maps-actions">
                            <button type="button" onclick="abrirNoMaps()" class="btn btn-info">
                                📱 Visualizar no Google Maps
                            </button>
                            <button type="button" onclick="calcularDistancia()" class="btn btn-secondary">
                                📏 Calcular Distância
                            </button>
                        </div>
                        <div id="distancia-info" style="display: none;" class="distancia-resultado">
                            <strong>Distância estimada:</strong> <span id="distancia-valor"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Seção 2: Detalhes da Corrida -->
                <div class="form-section">
                    <h3>🚗 Detalhes da Corrida</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="motorista_id">Motorista</label>
                            <select id="motorista_id" name="motorista_id" class="form-control">
                                <option value="">🕐 Escolher motorista depois</option>
                                <!-- Motoristas serão carregados via AJAX -->
                            </select>
                            <small class="form-text text-muted">
                                Você pode definir o motorista mais tarde se necessário
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label for="data_hora">Data e Horário *</label>
                            <input type="datetime-local" id="data_hora" name="data_hora" 
                                   class="form-control" required
                                   value="<?php echo $is_edit ? date('Y-m-d\TH:i', strtotime($rota->data_hora)) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="valor">Valor da Corrida *</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" id="valor" name="valor" 
                                       class="form-control" step="0.01" min="0" required
                                       placeholder="0,00"
                                       value="<?php echo $is_edit ? number_format($rota->valor, 2, '.', '') : ''; ?>">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Seção 3: Observações -->
                <div class="form-section">
                    <h3>📝 Informações Adicionais</h3>
                    
                    <div class="form-group">
                        <label for="observacoes">Observações</label>
                        <textarea id="observacoes" name="observacoes" 
                                  class="form-control" rows="3"
                                  placeholder="Informações importantes sobre a corrida (pontos de referência, instruções especiais, etc.)"><?php echo $is_edit ? esc_textarea($rota->observacoes) : ''; ?></textarea>
                    </div>
                    
                    <?php if ($is_edit): ?>
                    <div class="form-group">
                        <label for="status">Status da Rota</label>
                        <select id="status" name="status" class="form-control">
                            <option value="pendente" <?php selected($rota->status, 'pendente'); ?>>⏳ Pendente</option>
                            <option value="concluida" <?php selected($rota->status, 'concluida'); ?>>✅ Concluída</option>
                            <option value="cancelada" <?php selected($rota->status, 'cancelada'); ?>>❌ Cancelada</option>
                        </select>
                    </div>
                    <?php else: ?>
                    <input type="hidden" name="status" value="pendente">
                    <?php endif; ?>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-save"></i> <?php echo $is_edit ? 'Atualizar Rota' : 'Criar Rota'; ?>
                    </button>
                    <a href="<?php echo home_url('/car-drive/rotas'); ?>" class="btn btn-secondary">
                        Cancelar
                    </a>
                    <?php if ($is_edit && !empty($rota->motorista_id)): ?>
                    <button type="button" onclick="gerarLinkMotorista()" class="btn btn-info">
                        📱 Gerar Link para Motorista
                    </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.form-section {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.form-section:last-of-type {
    border-bottom: none;
}

.form-section h3 {
    color: #495057;
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #007cba;
}

/* Endereços */
.endereco-group {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 2rem;
    align-items: start;
}

.endereco-card {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1.5rem;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.origem-card {
    border-left: 4px solid #28a745;
}

.origem-card h4 {
    color: #28a745;
    margin-bottom: 1rem;
}

.destino-card {
    border-left: 4px solid #dc3545;
}

.destino-card h4 {
    color: #dc3545;
    margin-bottom: 1rem;
}

.endereco-divider {
    font-size: 2rem;
    color: #007cba;
    font-weight: bold;
    text-align: center;
    align-self: center;
}

.input-group {
    display: flex;
    gap: 0.5rem;
}

.input-group input {
    flex: 1;
}

.btn-search {
    background: #17a2b8;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    cursor: pointer;
    white-space: nowrap;
}

.btn-search:hover {
    background: #138496;
}

.maps-preview {
    margin-top: 1.5rem;
    padding: 1rem;
    background: #e3f2fd;
    border-radius: 8px;
}

.maps-actions {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}

/* Paradas */
.paradas-container { display: grid; gap: 1rem; }
.parada-card { background: #f8f9fa; border-radius: 12px; padding: 1rem; border: 2px solid transparent; }
.parada-card:hover { border-color: #e9ecef; }
.parada-remove { background: #dc3545; color: #fff; border: none; border-radius: 6px; padding: 8px 10px; cursor: pointer; }

.distancia-resultado {
    background: white;
    padding: 1rem;
    border-radius: 6px;
    border-left: 4px solid #007cba;
}

.form-actions {
    padding-top: 2rem;
    border-top: 1px solid #e9ecef;
    text-align: right;
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
}

.form-actions .btn {
    padding: 0.75rem 1.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .endereco-group {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .endereco-divider {
        display: none;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .maps-actions {
        flex-direction: column;
    }
}
</style>

<script>
// Paradas vindas do servidor para reidratar o formulário em Edição
var paradasPreload = <?php echo $is_edit
    ? json_encode(array_map(function($p){
        return [
            'formatted' => $p->endereco,
            'lat' => $p->latitude,
            'lon' => $p->longitude
        ];
    }, $paradas_result ?: []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    : '[]'; ?>;
jQuery(document).ready(function($) {
    
    // Carregar motoristas para o select
    loadMotoristasSelect();
    
    function loadMotoristasSelect() {
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_get_motoristas',
                nonce: window.carDriveAjax?.nonce || 'test'
            },
            success: function(response) {
                if (response.success && response.data) {
                    const motoristaSelect = $('#motorista_id');
                    response.data.forEach(function(motorista) {
                        const isSelected = <?php echo $is_edit && $rota->motorista_id ? $rota->motorista_id : 0; ?> == motorista.id;
                        motoristaSelect.append(`<option value="${motorista.id}" ${isSelected ? 'selected' : ''}>${motorista.nome}</option>`);
                    });
                }
            },
            error: function() {
                console.error('Erro ao carregar motoristas');
            }
        });
    }

    // Utilitário: debounce local (fallback se não existir)
    if (typeof window.debounce !== 'function') {
        window.debounce = function(func, wait) {
            var timeout;
            return function() {
                var context = this, args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(function() { func.apply(context, args); }, wait);
            };
        };
    }

    // === Autocomplete (Google ou Geoapify - PRIORIDADE: free) ===
    const geoapifyKey = (window.carDriveRotas?.geoapify_api_key) || '';
    const googleApiKey = (window.CarDriveConfig?.maps?.apiKey)
        || (window.carDriveConfig?.maps?.apiKey)
        || (window.carDriveRotas?.google_maps_api_key)
        || (window.carDriveAjax?.maps?.apiKey)
        || '';

    if (geoapifyKey) {
        initGeoapifyAutocomplete();
    } else {
        ensurePlacesLoaded(initPlacesAutocomplete);
    }

    function ensurePlacesLoaded(callback) {
        // Se já está disponível, chama imediatamente
        if (typeof window.google !== 'undefined' && google.maps && google.maps.places) {
            callback();
            return;
        }

        // Se não há script carregado e temos chave, injeta script
        const hasScript = !!document.querySelector('script[src*="maps.googleapis.com/maps/api/js"]');
        if (!hasScript && googleApiKey) {
            const s = document.createElement('script');
            s.src = `https://maps.googleapis.com/maps/api/js?key=${googleApiKey}&libraries=places`;
            s.async = true;
            s.defer = true;
            document.head.appendChild(s);
        }

        // Aguarda a API ficar disponível (inclusive se outra parte do sistema carregar)
        let attempts = 0;
        const timer = setInterval(function() {
            attempts++;
            if (typeof window.google !== 'undefined' && google.maps && google.maps.places) {
                clearInterval(timer);
                callback();
            } else if (attempts > 60) { // ~18s
                clearInterval(timer);
                console.warn('Google Places não ficou disponível a tempo. Continuando sem autocomplete.');
            }
        }, 300);
    }

    function initPlacesAutocomplete() {
        try {
            const origemInput = document.getElementById('origem_busca');
            const destinoInput = document.getElementById('destino_busca');
            if (!origemInput || !destinoInput || !google?.maps?.places?.Autocomplete) return;

            const options = { componentRestrictions: { country: ['br'] }, fields: ['formatted_address','geometry','name'], types: ['geocode'] };
            const acOrigem = new google.maps.places.Autocomplete(origemInput, options);
            const acDestino = new google.maps.places.Autocomplete(destinoInput, options);

            // Exibir sugestões mais cedo
            [origemInput, destinoInput].forEach(function(el) {
                el.addEventListener('input', function() {
                    if (el.value && el.value.length >= 2) {
                        const e = new KeyboardEvent('keydown', { key: 'ArrowDown', bubbles: true });
                        el.dispatchEvent(e);
                    }
                });
            });

            acOrigem.addListener('place_changed', function() {
                const place = acOrigem.getPlace();
                if (!place || !place.formatted_address) return;
                const addr = place.formatted_address;
                const lat = place.geometry?.location?.lat?.() ?? '';
                const lng = place.geometry?.location?.lng?.() ?? '';
                jQuery('#origem').val(addr);
                jQuery('#origem_formatted').val(addr);
                jQuery('#origem_lat').val(lat);
                jQuery('#origem_lng').val(lng);
                mostrarPreviewMapas();
            });

            acDestino.addListener('place_changed', function() {
                const place = acDestino.getPlace();
                if (!place || !place.formatted_address) return;
                const addr = place.formatted_address;
                const lat = place.geometry?.location?.lat?.() ?? '';
                const lng = place.geometry?.location?.lng?.() ?? '';
                jQuery('#destino').val(addr);
                jQuery('#destino_formatted').val(addr);
                jQuery('#destino_lat').val(lat);
                jQuery('#destino_lng').val(lng);
                mostrarPreviewMapas();
            });
        } catch (e) {
            console.warn('Places Autocomplete indisponível:', e);
        }
    }

    // === Geoapify Autocomplete (FREE) ===
    function initGeoapifyAutocomplete() {
        const origemInput = document.getElementById('origem_busca');
        const destinoInput = document.getElementById('destino_busca');
        if (!origemInput || !destinoInput) return;

        // Inject minimal styles for dropdown (high contrast text)
        if (!document.getElementById('cdm-autocomplete-style')) {
            const style = document.createElement('style');
            style.id = 'cdm-autocomplete-style';
            style.textContent = `
                .cdm-autocomplete{background:#fff;border:1px solid #dee2e6;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.12);max-height:280px;overflow-y:auto;color:#212529}
                .cdm-autocomplete .cdm-item{padding:10px 12px;cursor:pointer;font-size:14px;line-height:1.35;color:#212529;background:#fff}
                .cdm-autocomplete .cdm-item:hover{background:#f1f3f5;color:#212529}
                .cdm-autocomplete .cdm-item + .cdm-item{border-top:1px solid #f1f3f5}
            `;
            document.head.appendChild(style);
        }

        attachGeoapifyAutocomplete(origemInput, true);
        attachGeoapifyAutocomplete(destinoInput, false);

        // Funções de paradas (escopo de init, acessíveis aqui)
        function setWaypointValues(base, addr, lat, lon) {
            document.getElementById(base).value = addr;
            document.getElementById(base + '_formatted').value = addr;
            document.getElementById(base + '_lat').value = lat;
            document.getElementById(base + '_lng').value = lon;
        }

        function updateParadasJson() {
            const container = document.getElementById('paradas-container');
            const arr = [];
            // Cada cartão possui data-idx único; usar isso para ler os campos corretos
            container.querySelectorAll('.parada-card').forEach(function(card){
                const idxAttr = card.getAttribute('data-idx');
                if (!idxAttr) return;
                const base = `parada_${idxAttr}`;
                const formatted = document.getElementById(base + '_formatted')?.value || '';
                const lat = document.getElementById(base + '_lat')?.value || '';
                const lng = document.getElementById(base + '_lng')?.value || '';
                if (formatted) arr.push({ formatted, lat, lng });
            });
            const hidden = document.getElementById('paradas_json');
            if (hidden) hidden.value = JSON.stringify(arr);
        }

        function addParadaItem(prefill) {
            const container = document.getElementById('paradas-container');
            const displayNum = container.querySelectorAll('.parada-card').length + 1;
            const idx = Date.now(); // id único para evitar conflito após remoções
            const card = document.createElement('div');
            card.className = 'endereco-card parada-card';
            card.setAttribute('data-idx', idx);
            card.innerHTML = `
                <div class="parada-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.5rem;">
                    <h4 style="margin:0;">🟡 Parada ${displayNum}</h4>
                    <button type="button" class="parada-remove" title="Remover">✖</button>
                </div>
                <div class="form-group">
                    <label for="parada_${idx}_busca">Buscar endereço ou CEP</label>
                    <div class="input-group">
                        <input type="text" id="parada_${idx}_busca" class="form-control" placeholder="Digite nome da rua, número ou CEP...">
                    </div>
                </div>
                <div class="form-group">
                    <label for="parada_${idx}">Endereço da parada</label>
                    <textarea id="parada_${idx}" class="form-control" rows="2" placeholder="Endereço completo será preenchido automaticamente"></textarea>
                    <input type="hidden" id="parada_${idx}_formatted" />
                    <input type="hidden" id="parada_${idx}_lat" />
                    <input type="hidden" id="parada_${idx}_lng" />
                </div>
            `;
            container.appendChild(card);
            const busca = document.getElementById(`parada_${idx}_busca`);
            attachGeoapifyAutocomplete(busca, false, idx);
            card.querySelector('.parada-remove').addEventListener('click', function(){
                card.remove();
                // Recalcular numeração exibida
                container.querySelectorAll('.parada-card').forEach((c,i)=>{
                    const h = c.querySelector('h4');
                    if (h) h.textContent = `🟡 Parada ${i+1}`;
                });
                updateParadasJson();
            });
            if (prefill) {
                setWaypointValues(`parada_${idx}`, prefill.formatted || '', prefill.lat || '', prefill.lon || '');
            }
            updateParadasJson();
        }

        // Tornar global se necessário
        window.addParadaItem = addParadaItem;
        window.updateParadasJson = updateParadasJson;

        // Botão para adicionar paradas dinamicamente
        const btnAddParada = document.getElementById('btn-add-parada');
        if (btnAddParada) {
            btnAddParada.addEventListener('click', function(){
                addParadaItem();
            });
        }

        // Se estiver editando, reidratar paradas salvas
        try {
            if (Array.isArray(window.paradasPreload) && window.paradasPreload.length) {
                window.paradasPreload.forEach(function(p){ addParadaItem(p); });
                if (typeof updateParadasJson === 'function') { updateParadasJson(); }
            }
        } catch (e) { /* silencioso */ }

        function attachGeoapifyAutocomplete(inputEl, isOrigem, waypointIndex = null) {
            let controller;
            let dropdown;
            let lastQuery = '';
            let lastResults = [];
            let userBias = null; // {lat, lon}

            // Tentar usar geolocalização para melhorar ranking de resultados
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(pos){
                    userBias = { lat: pos.coords.latitude, lon: pos.coords.longitude };
                }, function(){ /* silencioso */ }, { enableHighAccuracy: false, timeout: 2000 });
            }

            inputEl.setAttribute('autocomplete', 'off');

            const debouncedFetch = debounce(async function() {
                const query = inputEl.value.trim();
                if (query.length < 2) { closeDropdown(); return; }

                if (controller) controller.abort();
                controller = new AbortController();
                try {
                    // Mostrar resultados anteriores imediatamente enquanto busca novos
                    if (lastQuery && query.startsWith(lastQuery) && lastResults.length) {
                        renderDropdown(lastResults, inputEl, isOrigem, true);
                    } else {
                        renderDropdown([{ formatted: 'Buscando...' }], inputEl, isOrigem, true, true);
                    }

                    // Montar URL com bias por localização para priorizar resultados próximos
                    const biasParam = userBias ? `&bias=proximity:${userBias.lon},${userBias.lat}` : '';
                    const url = `https://api.geoapify.com/v1/geocode/autocomplete?text=${encodeURIComponent(query + ' Brasil')}&limit=8&filter=countrycode:br${biasParam}&format=json&apiKey=${geoapifyKey}`;
                    const res = await fetch(url, { signal: controller.signal });
                    const data = await res.json();
                    const results = (data?.results) || [];
                    lastQuery = query;
                    lastResults = results;
                    renderDropdown(results, inputEl, isOrigem);
                } catch (e) { /* ignore */ }
            }, 120);

            inputEl.addEventListener('input', debouncedFetch);

            inputEl.addEventListener('blur', function() {
                setTimeout(closeDropdown, 200);
            });

            function renderDropdown(items, anchor, isOrigem, keepOpen, isLoading) {
                closeDropdown();
                dropdown = document.createElement('div');
                dropdown.className = 'cdm-autocomplete';
                dropdown.style.position = 'absolute';
                dropdown.style.zIndex = '9999';
                dropdown.style.width = anchor.offsetWidth + 'px';
                const rect = anchor.getBoundingClientRect();
                dropdown.style.left = rect.left + window.scrollX + 'px';
                dropdown.style.top = rect.bottom + window.scrollY + 'px';

                items.forEach(function(it) {
                    const item = document.createElement('div');
                    item.className = 'cdm-item';
                    item.textContent = it.formatted || (it.address_line1 && it.address_line2 ? (it.address_line1 + ', ' + it.address_line2) : '—');
                    if (isLoading) {
                        item.style.opacity = '0.7';
                        item.style.fontStyle = 'italic';
                    }
                    item.addEventListener('mousedown', function(e) {
                        e.preventDefault();
                        const addr = item.textContent;
                        const lat = it.lat;
                        const lon = it.lon;
                        if (waypointIndex !== null) {
                            const base = `parada_${waypointIndex}`;
                            setWaypointValues(base, addr, lat, lon);
                            updateParadasJson();
                        } else if (isOrigem) {
                            document.getElementById('origem').value = addr;
                            document.getElementById('origem_formatted').value = addr;
                            document.getElementById('origem_lat').value = lat;
                            document.getElementById('origem_lng').value = lon;
                        } else {
                            document.getElementById('destino').value = addr;
                            document.getElementById('destino_formatted').value = addr;
                            document.getElementById('destino_lat').value = lat;
                            document.getElementById('destino_lng').value = lon;
                        }
                        closeDropdown();
                        mostrarPreviewMapas();
                    });
                    dropdown.appendChild(item);
                });

                document.body.appendChild(dropdown);
                if (keepOpen && items.length === 1 && isLoading) {
                    // Mantém aberto enquanto busca (sinal visual)
                }
            }

            function closeDropdown() {
                if (dropdown && dropdown.parentNode) dropdown.parentNode.removeChild(dropdown);
                dropdown = null;
            }

            // Helpers para paradas
            function addParadaItem(prefill) {
                const container = document.getElementById('paradas-container');
                const idx = container.children.length;
                const row = document.createElement('div');
                row.className = 'parada-item';
                row.innerHTML = `
                    <div class="input-group">
                        <input type="text" id="parada_${idx}_busca" class="form-control" placeholder="Buscar parada...">
                        <input type="hidden" id="parada_${idx}" class="waypoint-endereco" />
                        <input type="hidden" id="parada_${idx}_formatted" />
                        <input type="hidden" id="parada_${idx}_lat" />
                        <input type="hidden" id="parada_${idx}_lng" />
                    </div>
                    <button type="button" class="parada-remove">✖</button>
                `;
                container.appendChild(row);
                const busca = document.getElementById(`parada_${idx}_busca`);
                attachGeoapifyAutocomplete(busca, false, idx);
                row.querySelector('.parada-remove').addEventListener('click', function(){
                    row.remove();
                    updateParadasJson();
                });
                if (prefill) {
                    setWaypointValues(`parada_${idx}`, prefill.formatted || '', prefill.lat || '', prefill.lon || '');
                }
                updateParadasJson();
            }

            function setWaypointValues(base, addr, lat, lon) {
                document.getElementById(base).value = addr;
                document.getElementById(base + '_formatted').value = addr;
                document.getElementById(base + '_lat').value = lat;
                document.getElementById(base + '_lng').value = lon;
            }

            function updateParadasJson() {
                const container = document.getElementById('paradas-container');
                const arr = [];
                Array.from(container.children).forEach(function(row, i){
                    const base = `parada_${i}`;
                    const formatted = document.getElementById(base + '_formatted')?.value || '';
                    const lat = document.getElementById(base + '_lat')?.value || '';
                    const lng = document.getElementById(base + '_lng')?.value || '';
                    if (formatted) arr.push({ formatted, lat, lng });
                });
                document.getElementById('paradas_json').value = JSON.stringify(arr);
            }
        }
    }
    
    // Form submission
    $('#rota-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = new FormData();
        
        // Garantir que o JSON de paradas está atualizado
        if (typeof window.updateParadasJson === 'function') { window.updateParadasJson(); }

        // Serializar campos do formulário (inclui os hidden de formatted/lat/lng)
        $(this).find('input, select, textarea').each(function() {
            var field = $(this);
            var name = field.attr('name');
            var value = field.val();
            
            if (name) {
                formData.append(name, value || '');
            }
        });
        
        // Garantir que os campos obrigatórios existam
        if (!formData.has('origem')) formData.append('origem', '');
        if (!formData.has('destino')) formData.append('destino', '');
        if (!formData.has('data_hora')) formData.append('data_hora', '');
        if (!formData.has('valor')) formData.append('valor', '');
        
        // Show loading
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Salvando...');
        
        // AJAX usando handler corrigido
        $.ajax({
            url: window.carDriveAjax?.ajax_url || '/wp-admin/admin-ajax.php',
            type: 'POST',
            data: {
                action: 'car_drive_save_rota', // Handler corrigido
                nonce: window.carDriveAjax?.nonce || 'test',
                id: formData.get('id') || '',
                origem: formData.get('origem'),
                destino: formData.get('destino'),
                origem_formatted: formData.get('origem_formatted') || formData.get('origem') || '',
                destino_formatted: formData.get('destino_formatted') || formData.get('destino') || '',
                origem_lat: formData.get('origem_lat') || '',
                origem_lng: formData.get('origem_lng') || '',
                destino_lat: formData.get('destino_lat') || '',
                destino_lng: formData.get('destino_lng') || '',
                motorista_id: formData.get('motorista_id'),
                data_hora: formData.get('data_hora'),
                valor: formData.get('valor'),
                observacoes: formData.get('observacoes'),
                status: formData.get('status') || 'pendente',
                paradas_json: formData.get('paradas_json') || '[]'
            },
            success: function(response) {
                console.log('Save Rota Response:', response);
                
                if (response.success) {
                    showSuccessMessage(response.data.message);
                    
                    // Redirect to list after a short delay
                    setTimeout(function() {
                        window.location.href = '<?php echo home_url("/car-drive/rotas"); ?>';
                    }, 1500);
                } else {
                    if (response.data && response.data.errors) {
                        showFormErrors(response.data.errors);
                    } else {
                        showErrorMessage('Erro: ' + (response.data?.message || response.data || 'Erro desconhecido'));
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Save Rota Error:', {xhr, status, error});
                showErrorMessage('Erro de conexão. Tente novamente.');
            },
            complete: function() {
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
    
    // Funções para mostrar mensagens
    function showSuccessMessage(message) {
        $('.status-message').remove();
        const alertHtml = `
            <div class="status-message alert alert-success" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 0.375rem;">
                ✅ ${message}
            </div>
        `;
        $('.page-header').after(alertHtml);
        
        setTimeout(() => $('.status-message').fadeOut(), 5000);
    }
    
    function showErrorMessage(message) {
        $('.status-message').remove();
        const alertHtml = `
            <div class="status-message alert alert-danger" style="margin: 1rem 0; padding: 0.75rem 1rem; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 0.375rem;">
                ❌ ${message}
            </div>
        `;
        $('.page-header').after(alertHtml);
        
        setTimeout(() => $('.status-message').fadeOut(), 8000);
    }
    
    function showFormErrors(errors) {
        $('.form-error').remove();
        
        Object.keys(errors).forEach(function(field) {
            const fieldElement = $(`#${field}`);
            if (fieldElement.length) {
                fieldElement.addClass('is-invalid');
                fieldElement.after(`<div class="form-error invalid-feedback">${errors[field]}</div>`);
            }
        });
        
        showErrorMessage('Por favor, corrija os erros no formulário.');
    }
});

// Função para buscar endereço
function buscarEndereco(tipo) {
    const inputBusca = document.getElementById(tipo + '_busca');
    const inputEndereco = document.getElementById(tipo);
    const termo = inputBusca.value.trim();
    
    if (!termo) {
        alert('Digite um endereço ou CEP para buscar');
        return;
    }
    
    // Mostrar loading
    const btnBuscar = event.target;
    const textOriginal = btnBuscar.textContent;
    btnBuscar.textContent = '🔄 Buscando...';
    btnBuscar.disabled = true;
    
    // Se parece com CEP, usar busca de CEP
    const cepPattern = /^\d{5}-?\d{3}$/;
    if (cepPattern.test(termo.replace(/\D/g, ''))) {
        buscarCEP(termo.replace(/\D/g, ''), inputEndereco, btnBuscar, textOriginal);
    } else {
        // Buscar via Google Places/Geocoding
        buscarViaGoogle(termo, inputEndereco, btnBuscar, textOriginal);
    }
}

function buscarCEP(cep, inputEndereco, btnBuscar, textOriginal) {
    if (cep.length !== 8) {
        alert('CEP deve ter 8 dígitos');
        btnBuscar.textContent = textOriginal;
        btnBuscar.disabled = false;
        return;
    }
    
    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then(response => response.json())
        .then(data => {
            if (data.erro) {
                throw new Error('CEP não encontrado');
            }
            
            const enderecoCompleto = `${data.logradouro}, ${data.bairro}, ${data.localidade} - ${data.uf}, ${cep}`;
            inputEndereco.value = enderecoCompleto;
            
            // Mostrar preview dos mapas
            mostrarPreviewMapas();
            
        })
        .catch(error => {
            console.error('Erro ao buscar CEP:', error);
            alert('Erro ao buscar CEP: ' + error.message);
        })
        .finally(() => {
            btnBuscar.textContent = textOriginal;
            btnBuscar.disabled = false;
        });
}

function buscarViaGoogle(termo, inputEndereco, btnBuscar, textOriginal) {
    // Tenta usar Places TextSearch quando disponível; cai para termo + ', Brasil'
    try {
        if (typeof google !== 'undefined' && google.maps && google.maps.places) {
            const service = new google.maps.places.PlacesService(document.createElement('div'));
            const request = { query: termo + ' Brasil', fields: ['formatted_address','geometry'] };
            service.textSearch(request, function(results, status) {
                if (status === google.maps.places.PlacesServiceStatus.OK && results && results.length) {
                    const r = results[0];
                    inputEndereco.value = r.formatted_address;
                    const isOrigem = inputEndereco.id === 'origem';
                    if (isOrigem) {
                        document.getElementById('origem_formatted').value = r.formatted_address || '';
                        document.getElementById('origem_lat').value = r.geometry?.location?.lat?.() ?? '';
                        document.getElementById('origem_lng').value = r.geometry?.location?.lng?.() ?? '';
                    } else {
                        document.getElementById('destino_formatted').value = r.formatted_address || '';
                        document.getElementById('destino_lat').value = r.geometry?.location?.lat?.() ?? '';
                        document.getElementById('destino_lng').value = r.geometry?.location?.lng?.() ?? '';
                    }
                    mostrarPreviewMapas();
                } else {
                    inputEndereco.value = termo + ', Brasil';
                }
                btnBuscar.textContent = textOriginal;
                btnBuscar.disabled = false;
            });
            return;
        }
    } catch (e) { /* ignora e faz fallback */ }

    inputEndereco.value = termo + ', Brasil';
    mostrarPreviewMapas();
    btnBuscar.textContent = textOriginal;
    btnBuscar.disabled = false;
}

function mostrarPreviewMapas() {
    const origem = document.getElementById('origem').value;
    const destino = document.getElementById('destino').value;
    
    if (origem && destino) {
        document.querySelector('.maps-preview').style.display = 'block';
    }
}

function abrirNoMaps() {
    const origem = document.getElementById('origem').value;
    const destino = document.getElementById('destino').value;
    const paradas = JSON.parse(document.getElementById('paradas_json')?.value || '[]');
    
    if (!origem || !destino) {
        alert('Preencha origem e destino primeiro');
        return;
    }
    
    const parts = [origem].concat(paradas.map(p => p.formatted)).concat([destino]);
    const url = `https://www.google.com/maps/dir/${parts.map(p=>encodeURIComponent(p)).join('/')}`;
    window.open(url, '_blank');
}

function calcularDistancia() {
    // Funcionalidade para implementar futuramente com Google Distance Matrix API
    document.getElementById('distancia-info').style.display = 'block';
    document.getElementById('distancia-valor').textContent = 'Calculando... (funcionalidade em desenvolvimento)';
    
    // Implementação futura:
    /*
    const service = new google.maps.DistanceMatrixService();
    service.getDistanceMatrix({
        origins: [origem],
        destinations: [destino],
        travelMode: google.maps.TravelMode.DRIVING,
        unitSystem: google.maps.UnitSystem.METRIC,
    }, function(response, status) {
        if (status === 'OK') {
            const distance = response.rows[0].elements[0].distance.text;
            const duration = response.rows[0].elements[0].duration.text;
            document.getElementById('distancia-valor').textContent = `${distance} (${duration})`;
        }
    });
    */
}

function gerarLinkMotorista() {
    const origem = document.getElementById('origem').value;
    const destino = document.getElementById('destino').value;
    const paradas = JSON.parse(document.getElementById('paradas_json')?.value || '[]');
    
    if (!origem || !destino) {
        alert('Preencha origem e destino primeiro');
        return;
    }
    
    const parts = [origem].concat(paradas.map(p => p.formatted)).concat([destino]);
    const googleMapsLink = `https://www.google.com/maps/dir/${parts.map(p=>encodeURIComponent(p)).join('/')}`;
    const wazeLink = `https://waze.com/ul?q=${encodeURIComponent(destino)}&navigate=yes`;
    
    const paradasTexto = paradas.length ? (`\nParadas:\n- ` + paradas.map(p=>p.formatted).join('\n- ')) : '';
    const message = `Links para navegação:\n\nOrigem: ${origem}\nDestino: ${destino}${paradasTexto}\n\nGoogle Maps:\n${googleMapsLink}\n\nWaze:\n${wazeLink}`;
    
    if (navigator.share) {
        navigator.share({
            title: 'Links de Navegação',
            text: message
        });
    } else {
        // Copiar para clipboard
        navigator.clipboard.writeText(message).then(function() {
            alert('Links copiados para a área de transferência!');
        }, function() {
            prompt('Copie os links abaixo:', message);
        });
    }
}
</script>
