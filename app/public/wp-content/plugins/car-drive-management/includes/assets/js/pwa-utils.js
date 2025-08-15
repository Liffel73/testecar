
        /**
         * Car Drive PWA Utilities
         */
        
        class CarDrivePWA {
            constructor() {
                this.isInstalled = false;
                this.isOnline = navigator.onLine;
                this.init();
            }
            
            init() {
                this.detectInstallation();
                this.setupNetworkListeners();
                this.setupPWAListeners();
            }
            
            detectInstallation() {
                // Detectar se está executando como PWA
                this.isInstalled = window.matchMedia('(display-mode: standalone)').matches ||
                                 window.navigator.standalone === true;
                                 
                if (this.isInstalled) {
                    document.body.classList.add('pwa-installed');
                    console.log('🚗 Car Drive PWA: Executando como PWA instalado');
                }
            }
            
            setupNetworkListeners() {
                window.addEventListener('online', () => {
                    this.isOnline = true;
                    this.showNetworkStatus('online');
                });
                
                window.addEventListener('offline', () => {
                    this.isOnline = false;
                    this.showNetworkStatus('offline');
                });
            }
            
            setupPWAListeners() {
                // Controlar comportamento de links
                if (this.isInstalled) {
                    document.addEventListener('click', (e) => {
                        const link = e.target.closest('a');
                        if (link && link.hostname !== window.location.hostname) {
                            // Abrir links externos no navegador
                            e.preventDefault();
                            window.open(link.href, '_blank');
                        }
                    });
                }
            }
            
            showNetworkStatus(status) {
                const existing = document.querySelector('.network-status');
                if (existing) existing.remove();
                
                const statusEl = document.createElement('div');
                statusEl.className = 'network-status network-' + status;
                statusEl.innerHTML = status === 'online' ? 
                    '✅ Conectado' : '❌ Modo Offline';
                statusEl.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    padding: 10px 20px;
                    border-radius: 25px;
                    color: white;
                    font-weight: 600;
                    z-index: 1001;
                    animation: slideIn 0.3s ease;
                    background: ${status === 'online' ? '#28a745' : '#dc3545'};
                `;
                
                document.body.appendChild(statusEl);
                
                setTimeout(() => {
                    statusEl.style.opacity = '0';
                    setTimeout(() => statusEl.remove(), 300);
                }, 3000);
            }
            
            async checkForUpdates() {
                if ('serviceWorker' in navigator) {
                    const registration = await navigator.serviceWorker.getRegistration();
                    if (registration) {
                        await registration.update();
                    }
                }
            }
            
            shareContent(data) {
                if (navigator.share) {
                    return navigator.share(data);
                } else {
                    // Fallback para clipboard
                    if (navigator.clipboard) {
                        return navigator.clipboard.writeText(data.url || data.text);
                    }
                }
            }
        }
        
        // Inicializar PWA utilities
        window.carDrivePWA = new CarDrivePWA();
        
        // CSS para animações
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            
            .pwa-installed .page-header {
                padding-top: env(safe-area-inset-top, 0);
            }
        `;
        document.head.appendChild(style);
        