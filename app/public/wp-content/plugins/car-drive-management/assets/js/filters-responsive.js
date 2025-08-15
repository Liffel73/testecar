/**
 * Car Drive - Filtros Responsivos com Sanfona
 */

(function() {
    'use strict';
    
    document.addEventListener('DOMContentLoaded', function() {
        initializeFilters();
    });
    
    function initializeFilters() {
        const filtersContainer = document.querySelector('.filters-container');
        if (!filtersContainer) return;
        
        // Adiciona o botão toggle para mobile
        const filterToggle = createFilterToggle();
        filtersContainer.insertBefore(filterToggle, filtersContainer.firstChild);
        
        // Adiciona evento de clique no toggle
        filterToggle.addEventListener('click', toggleFilters);
        
        // Conta filtros ativos
        updateActiveFiltersCount();
        
        // Monitora mudanças nos filtros
        const filterInputs = filtersContainer.querySelectorAll('input, select');
        filterInputs.forEach(input => {
            input.addEventListener('change', updateActiveFiltersCount);
            input.addEventListener('input', updateActiveFiltersCount);
        });
        
        // Auto-submit quando muda select (opcional)
        const selectElements = filtersContainer.querySelectorAll('select');
        selectElements.forEach(select => {
            select.addEventListener('change', function() {
                if (window.innerWidth > 768) {
                    // Auto-submit apenas no desktop
                    setTimeout(() => {
                        const form = this.closest('form');
                        if (form) form.submit();
                    }, 300);
                }
            });
        });
        
        // Fecha filtros ao clicar fora (mobile)
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!filtersContainer.contains(e.target)) {
                    closeFilters();
                }
            }
        });
        
        // Ajusta ao redimensionar a janela
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (window.innerWidth > 768) {
                    // Remove classes mobile no desktop
                    const form = filtersContainer.querySelector('.filters-form');
                    const toggle = filtersContainer.querySelector('.filter-toggle');
                    if (form) form.classList.remove('show');
                    if (toggle) toggle.classList.remove('active');
                }
            }, 250);
        });
    }
    
    function createFilterToggle() {
        const toggle = document.createElement('button');
        toggle.className = 'filter-toggle';
        toggle.type = 'button';
        toggle.innerHTML = `
            <div class="filter-toggle-icon">
                <span>🔍 Filtros</span>
                <span class="filter-badge" style="display: none;">0</span>
            </div>
            <span class="filter-toggle-arrow"></span>
        `;
        return toggle;
    }
    
    function toggleFilters() {
        const toggle = this;
        const form = toggle.nextElementSibling;
        
        toggle.classList.toggle('active');
        form.classList.toggle('show');
        
        // Adiciona ARIA para acessibilidade
        const isExpanded = form.classList.contains('show');
        toggle.setAttribute('aria-expanded', isExpanded);
        form.setAttribute('aria-hidden', !isExpanded);
    }
    
    function closeFilters() {
        const container = document.querySelector('.filters-container');
        if (!container) return;
        
        const toggle = container.querySelector('.filter-toggle');
        const form = container.querySelector('.filters-form');
        
        if (toggle && form) {
            toggle.classList.remove('active');
            form.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
            form.setAttribute('aria-hidden', 'true');
        }
    }
    
    function updateActiveFiltersCount() {
        const container = document.querySelector('.filters-container');
        if (!container) return;
        
        let activeCount = 0;
        
        // Conta inputs preenchidos
        const searchInput = container.querySelector('#search');
        if (searchInput && searchInput.value.trim()) {
            activeCount++;
        }
        
        // Conta selects com valor diferente do padrão
        const statusSelect = container.querySelector('#status');
        if (statusSelect && statusSelect.value) {
            activeCount++;
        }
        
        // Atualiza badge
        const badge = container.querySelector('.filter-badge');
        if (badge) {
            if (activeCount > 0) {
                badge.textContent = activeCount;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        }
        
        // Adiciona classe se há filtros ativos
        if (activeCount > 0) {
            container.classList.add('has-active-filters');
        } else {
            container.classList.remove('has-active-filters');
        }
    }
    
    // Função auxiliar para debounce
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Auto-busca com delay (opcional)
    const searchInput = document.querySelector('#search');
    if (searchInput) {
        const debouncedSearch = debounce(function() {
            const form = this.closest('form');
            if (form && window.innerWidth > 768) {
                // Auto-busca apenas no desktop
                form.submit();
            }
        }, 500);
        
        searchInput.addEventListener('input', debouncedSearch);
    }
    
})();