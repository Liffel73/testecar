/**
 * Car Drive - Header Moderno JavaScript
 * Versão 1.0 - Controle do header responsivo
 */

(function() {
    'use strict';

    class CarDriveHeader {
        constructor() {
            this.header = document.querySelector('.car-drive-header');
            this.mobileToggle = document.querySelector('.header-mobile-toggle');
            this.mobileMenu = document.querySelector('.header-mobile-menu');
            this.isMobileMenuOpen = false;
            
            this.init();
        }

        init() {
            if (!this.header) {
                console.warn('Car Drive Header: Header não encontrado');
                return;
            }

            this.bindEvents();
            this.setupScrollEffects();
            this.setupActiveMenu();
            this.setupAccessibility();
            
            console.log('Car Drive Header: Inicializado com sucesso');
        }

        bindEvents() {
            // Toggle do menu mobile
            if (this.mobileToggle) {
                // CORREÇÃO: Garantir que o ícone esteja centralizado
                const toggleIcon = this.mobileToggle.querySelector('.toggle-icon');
                if (toggleIcon) {
                    toggleIcon.style.display = 'inline-block';
                    toggleIcon.style.lineHeight = '1';
                    toggleIcon.style.verticalAlign = 'middle';
                }
                
                this.mobileToggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.toggleMobileMenu();
                });
            }

            // Fechar menu ao clicar fora
            document.addEventListener('click', (e) => {
                if (this.isMobileMenuOpen && 
                    !this.header.contains(e.target) && 
                    !this.mobileMenu.contains(e.target)) {
                    this.closeMobileMenu();
                }
            });

            // Fechar menu ao redimensionar para desktop
            window.addEventListener('resize', () => {
                if (window.innerWidth > 768 && this.isMobileMenuOpen) {
                    this.closeMobileMenu();
                }
                
                // CORREÇÃO: Gerenciar visibilidade do header-user
                this.handleHeaderUserVisibility();
            });
            
            // CORREÇÃO: Verificar visibilidade inicial
            this.handleHeaderUserVisibility();

            // Navegação por teclado
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.isMobileMenuOpen) {
                    this.closeMobileMenu();
                }
            });
        }

        toggleMobileMenu() {
            console.log('Toggle mobile menu clicked');
            if (this.isMobileMenuOpen) {
                this.closeMobileMenu();
            } else {
                this.openMobileMenu();
            }
        }

        openMobileMenu() {
            console.log('Opening mobile menu');
            if (!this.mobileMenu) {
                console.error('Mobile menu not found');
                return;
            }

            this.mobileMenu.classList.add('show');
            this.isMobileMenuOpen = true;
            
            // Focar no primeiro item do menu
            const firstMenuItem = this.mobileMenu.querySelector('.header-menu a');
            if (firstMenuItem) {
                setTimeout(() => firstMenuItem.focus(), 100);
            }

            // Atualizar aria-label do botão
            if (this.mobileToggle) {
                this.mobileToggle.setAttribute('aria-expanded', 'true');
                this.mobileToggle.setAttribute('aria-label', 'Fechar menu');
            }

            // Prevenir scroll do body
            document.body.style.overflow = 'hidden';
            // criar backdrop simples para destacar o drawer
            if (!document.querySelector('.cd-mobile-backdrop')) {
                const b = document.createElement('div');
                b.className = 'cd-mobile-backdrop';
                b.style.cssText = 'position:fixed;inset:var(--header-height,70px) 0 0 0;background:rgba(0,0,0,.35);backdrop-filter:blur(1px);z-index:999;opacity:0;transition:opacity .2s ease;';
                document.body.appendChild(b);
                setTimeout(()=>{ b.style.opacity = '1'; }, 0);
                b.addEventListener('click', ()=> this.closeMobileMenu());
            }
        }

        closeMobileMenu() {
            if (!this.mobileMenu) return;

            this.mobileMenu.classList.remove('show');
            this.isMobileMenuOpen = false;

            // Atualizar aria-label do botão
            if (this.mobileToggle) {
                this.mobileToggle.setAttribute('aria-expanded', 'false');
                this.mobileToggle.setAttribute('aria-label', 'Abrir menu');
            }

            // Restaurar scroll do body
            document.body.style.overflow = '';
            const b = document.querySelector('.cd-mobile-backdrop');
            if (b) { b.style.opacity='0'; setTimeout(()=> b.remove(), 200); }

            // Focar no botão toggle
            if (this.mobileToggle) {
                this.mobileToggle.focus();
            }
        }

        setupScrollEffects() {
            let lastScrollTop = 0;
            const scrollThreshold = 100;

            window.addEventListener('scroll', () => {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // Adicionar/remover classe para efeito de scroll
                if (scrollTop > scrollThreshold) {
                    this.header.classList.add('scrolled');
                } else {
                    this.header.classList.remove('scrolled');
                }

                // Auto-hide header em scroll (opcional)
                if (scrollTop > lastScrollTop && scrollTop > 200) {
                    // Scrolling down
                    this.header.style.transform = 'translateY(-100%)';
                } else {
                    // Scrolling up
                    this.header.style.transform = 'translateY(0)';
                }

                lastScrollTop = scrollTop;
            });
        }

        setupActiveMenu() {
            const currentPath = window.location.pathname;
            const menuItems = document.querySelectorAll('.header-menu a');

            menuItems.forEach(item => {
                const href = item.getAttribute('href');
                if (href && currentPath.includes(href.split('/').pop())) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        }

        setupAccessibility() {
            // Adicionar atributos ARIA
            if (this.mobileToggle) {
                this.mobileToggle.setAttribute('aria-expanded', 'false');
                this.mobileToggle.setAttribute('aria-label', 'Abrir menu');
                this.mobileToggle.setAttribute('aria-controls', 'header-mobile-menu');
            }

            if (this.mobileMenu) {
                this.mobileMenu.setAttribute('id', 'header-mobile-menu');
                this.mobileMenu.setAttribute('aria-hidden', 'true');
            }

            // Navegação por teclado no menu mobile
            if (this.mobileMenu) {
                const menuItems = this.mobileMenu.querySelectorAll('.header-menu a');
                const firstItem = menuItems[0];
                const lastItem = menuItems[menuItems.length - 1];

                menuItems.forEach((item, index) => {
                    item.addEventListener('keydown', (e) => {
                        switch (e.key) {
                            case 'ArrowDown':
                                e.preventDefault();
                                const nextItem = menuItems[index + 1] || firstItem;
                                nextItem.focus();
                                break;
                            case 'ArrowUp':
                                e.preventDefault();
                                const prevItem = menuItems[index - 1] || lastItem;
                                prevItem.focus();
                                break;
                            case 'Home':
                                e.preventDefault();
                                firstItem.focus();
                                break;
                            case 'End':
                                e.preventDefault();
                                lastItem.focus();
                                break;
                        }
                    });
                });
            }
        }

        // CORREÇÃO: Método para gerenciar visibilidade do header-user
        handleHeaderUserVisibility() {
            const headerUser = document.querySelector('.header-user');
            if (headerUser) {
                if (window.innerWidth <= 768) {
                    headerUser.style.display = 'none';
                } else {
                    headerUser.style.display = '';
                }
            }
        }

        // Métodos públicos para uso externo
        get isOpen() {
            return this.isMobileMenuOpen;
        }

        open() {
            this.openMobileMenu();
        }

        close() {
            this.closeMobileMenu();
        }
    }

    // Inicializar quando o DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            new CarDriveHeader();
        });
    } else {
        new CarDriveHeader();
    }

    // Expor para uso global
    window.CarDriveHeader = CarDriveHeader;

})(); 