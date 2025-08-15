<?php
/**
 * Car Drive - PWA Handler
 * Versão 4.0 - Progressive Web App
 */

if (!defined("ABSPATH")) {
    exit;
}

class CarDrivePWAHandler {
    
    private static $instance = null;
    private $plugin_url;
    private $plugin_path;
    private $version;
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->plugin_url = plugin_dir_url(__FILE__ . "../");
        $this->plugin_path = plugin_dir_path(__FILE__ . "../");
        $this->version = time();
        
        $this->init();
    }
    
    private function init() {
        // Hooks
        add_action('wp_head', array($this, 'add_pwa_meta_tags'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_pwa_assets'));
        add_action('init', array($this, 'handle_manifest_request'));
        add_action('init', array($this, 'handle_service_worker_request'));
        add_action('wp_footer', array($this, 'register_service_worker'));
        
        // Criar arquivos se necessário
        add_action('wp_loaded', array($this, 'ensure_pwa_files_exist'));
        
        error_log('🚗 Car Drive PWA Handler inicializado');
    }
    
    /**
     * Adicionar meta tags PWA
     */
    public function add_pwa_meta_tags() {
        if (!$this->is_car_drive_page()) {
            return;
        }
        
        echo "\n<!-- Car Drive PWA Meta Tags -->\n";
        echo '<link rel="manifest" href="/car-drive-manifest.json">' . "\n";
        echo '<meta name="mobile-web-app-capable" content="yes">' . "\n";
        echo '<meta name="apple-mobile-web-app-capable" content="yes">' . "\n";
        echo '<meta name="apple-mobile-web-app-status-bar-style" content="default">' . "\n";
        echo '<meta name="apple-mobile-web-app-title" content="Car Drive">' . "\n";
        echo '<meta name="application-name" content="Car Drive">' . "\n";
        echo '<meta name="msapplication-TileColor" content="#007cba">' . "\n";
        echo '<meta name="msapplication-starturl" content="/car-drive/dashboard/">' . "\n";
        
        // Ícones Apple
        echo '<link rel="apple-touch-icon" sizes="57x57" href="' . $this->plugin_url . 'assets/icons/apple-icon-57x57.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="60x60" href="' . $this->plugin_url . 'assets/icons/apple-icon-60x60.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="72x72" href="' . $this->plugin_url . 'assets/icons/apple-icon-72x72.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="76x76" href="' . $this->plugin_url . 'assets/icons/apple-icon-76x76.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="114x114" href="' . $this->plugin_url . 'assets/icons/apple-icon-114x114.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="120x120" href="' . $this->plugin_url . 'assets/icons/apple-icon-120x120.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="144x144" href="' . $this->plugin_url . 'assets/icons/apple-icon-144x144.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="152x152" href="' . $this->plugin_url . 'assets/icons/apple-icon-152x152.png">' . "\n";
        echo '<link rel="apple-touch-icon" sizes="180x180" href="' . $this->plugin_url . 'assets/icons/apple-icon-180x180.png">' . "\n";
        
        // Ícones Android
        echo '<link rel="icon" type="image/png" sizes="192x192" href="' . $this->plugin_url . 'assets/icons/android-icon-192x192.png">' . "\n";
        echo '<link rel="icon" type="image/png" sizes="32x32" href="' . $this->plugin_url . 'assets/icons/favicon-32x32.png">' . "\n";
        echo '<link rel="icon" type="image/png" sizes="96x96" href="' . $this->plugin_url . 'assets/icons/favicon-96x96.png">' . "\n";
        echo '<link rel="icon" type="image/png" sizes="16x16" href="' . $this->plugin_url . 'assets/icons/favicon-16x16.png">' . "\n";
        
        echo '<!-- End Car Drive PWA Meta Tags -->' . "\n";
    }
    
    /**
     * Enqueue PWA assets
     */
    public function enqueue_pwa_assets() {
        if (!$this->is_car_drive_page()) {
            return;
        }
        
        // Analytics JavaScript
        wp_enqueue_script(
            'car-drive-analytics',
            $this->plugin_url . 'assets/js/analytics.js',
            array(),
            $this->version,
            true
        );
        
        // PWA utilities
        wp_enqueue_script(
            'car-drive-pwa',
            $this->plugin_url . 'assets/js/pwa-utils.js',
            array(),
            $this->version,
            true
        );
        
        // Configurações PWA
        wp_localize_script('car-drive-pwa', 'carDrivePWAConfig', array(
            'manifestUrl' => '/car-drive-manifest.json',
            'serviceWorkerUrl' => '/car-drive-sw.js',
            'isInstallable' => true,
            'installPrompt' => array(
                'title' => 'Instalar Car Drive',
                'message' => 'Instale o Car Drive para acesso rápido e funcionamento offline.',
                'acceptText' => 'Instalar',
                'dismissText' => 'Agora não'
            )
        ));
    }
    
    /**
     * Manipular requisição do manifest
     */
    public function handle_manifest_request() {
        if ($_SERVER['REQUEST_URI'] === '/car-drive-manifest.json') {
            header('Content-Type: application/json');
            header('Cache-Control: public, max-age=3600');
            
            $manifest = $this->get_manifest_data();
            echo json_encode($manifest, JSON_PRETTY_PRINT);
            exit;
        }
    }
    
    /**
     * Manipular requisição do service worker
     */
    public function handle_service_worker_request() {
        if ($_SERVER['REQUEST_URI'] === '/car-drive-sw.js') {
            header('Content-Type: application/javascript');
            header('Cache-Control: public, max-age=3600');
            header('Service-Worker-Allowed: /');
            
            $service_worker = $this->get_service_worker_content();
            echo $service_worker;
            exit;
        }
    }
    
    /**
     * Registrar service worker
     */
    public function register_service_worker() {
        if (!$this->is_car_drive_page()) {
            return;
        }
        
        ?>
        <script>
        // Registrar Service Worker
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/car-drive-sw.js', {
                    scope: '/car-drive/'
                })
                .then(function(registration) {
                    console.log('🚗 Car Drive SW registrado:', registration.scope);
                    
                    // Verificar atualizações
                    registration.addEventListener('updatefound', function() {
                        const newWorker = registration.installing;
                        newWorker.addEventListener('statechange', function() {
                            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                // Nova versão disponível
                                if (confirm('Nova versão do Car Drive disponível. Atualizar agora?')) {
                                    window.location.reload();
                                }
                            }
                        });
                    });
                })
                .catch(function(error) {
                    console.log('🚗 Car Drive SW falhou:', error);
                });
            });
        }
        
        // PWA Install Prompt
        let deferredPrompt;
        
        window.addEventListener('beforeinstallprompt', function(e) {
            console.log('🚗 PWA Install prompt disponível');
            e.preventDefault();
            deferredPrompt = e;
            
            // Mostrar botão de instalação personalizado
            showInstallButton();
        });
        
        function showInstallButton() {
            // Criar botão de instalação se não existir
            if (document.querySelector('.pwa-install-button')) return;
            
            const installButton = document.createElement('button');
            installButton.className = 'pwa-install-button';
            installButton.innerHTML = '📱 Instalar App';
            installButton.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: linear-gradient(135deg, #007cba, #005a87);
                color: white;
                border: none;
                border-radius: 25px;
                padding: 12px 24px;
                font-weight: 600;
                box-shadow: 0 4px 15px rgba(0, 124, 186, 0.3);
                cursor: pointer;
                z-index: 1000;
                font-size: 14px;
                transition: all 0.3s ease;
            `;
            
            installButton.addEventListener('click', function() {
                if (deferredPrompt) {
                    deferredPrompt.prompt();
                    deferredPrompt.userChoice.then(function(choiceResult) {
                        if (choiceResult.outcome === 'accepted') {
                            console.log('🚗 PWA instalado pelo usuário');
                            trackCarDriveEvent('pwa_installed', { method: 'prompt' });
                        }
                        deferredPrompt = null;
                        installButton.remove();
                    });
                }
            });
            
            installButton.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 6px 20px rgba(0, 124, 186, 0.4)';
            });
            
            installButton.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 4px 15px rgba(0, 124, 186, 0.3)';
            });
            
            document.body.appendChild(installButton);
            
            // Remover após 10 segundos se não clicado
            setTimeout(function() {
                if (installButton.parentNode) {
                    installButton.style.opacity = '0';
                    setTimeout(function() {
                        installButton.remove();
                    }, 300);
                }
            }, 10000);
        }
        
        // Detectar quando PWA foi instalado
        window.addEventListener('appinstalled', function(e) {
            console.log('🚗 PWA foi instalado');
            trackCarDriveEvent('pwa_installed', { method: 'browser' });
            
            // Remover botão de instalação se existir
            const installButton = document.querySelector('.pwa-install-button');
            if (installButton) {
                installButton.remove();
            }
        });
        </script>
        <?php
    }
    
    /**
     * Obter dados do manifest
     */
    private function get_manifest_data() {
        return array(
            'name' => 'Car Drive Management',
            'short_name' => 'Car Drive',
            'description' => 'Sistema completo de gestão de rotas, motoristas e veículos',
            'start_url' => '/car-drive/dashboard/',
            'display' => 'standalone',
            'background_color' => '#007cba',
            'theme_color' => '#007cba',
            'orientation' => 'portrait-primary',
            'lang' => 'pt-BR',
            'dir' => 'ltr',
            'scope' => '/car-drive/',
            'categories' => array('business', 'productivity', 'transportation'),
            'icons' => array(
                array(
                    'src' => $this->plugin_url . 'assets/icons/icon-72x72.png',
                    'sizes' => '72x72',
                    'type' => 'image/png',
                    'purpose' => 'any'
                ),
                array(
                    'src' => $this->plugin_url . 'assets/icons/icon-96x96.png',
                    'sizes' => '96x96',
                    'type' => 'image/png',
                    'purpose' => 'any'
                ),
                array(
                    'src' => $this->plugin_url . 'assets/icons/icon-128x128.png',
                    'sizes' => '128x128',
                    'type' => 'image/png',
                    'purpose' => 'any'
                ),
                array(
                    'src' => $this->plugin_url . 'assets/icons/icon-144x144.png',
                    'sizes' => '144x144',
                    'type' => 'image/png',
                    'purpose' => 'any'
                ),
                array(
                    'src' => $this->plugin_url . 'assets/icons/icon-152x152.png',
                    'sizes' => '152x152',
                    'type' => 'image/png',
                    'purpose' => 'any'
                ),
                array(
                    'src' => $this->plugin_url . 'assets/icons/icon-192x192.png',
                    'sizes' => '192x192',
                    'type' => 'image/png',
                    'purpose' => 'any'
                ),
                array(
                    'src' => $this->plugin_url . 'assets/icons/icon-384x384.png',
                    'sizes' => '384x384',
                    'type' => 'image/png',
                    'purpose' => 'any'
                ),
                array(
                    'src' => $this->plugin_url . 'assets/icons/icon-512x512.png',
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any maskable'
                )
            ),
            'shortcuts' => array(
                array(
                    'name' => 'Dashboard',
                    'short_name' => 'Dashboard',
                    'description' => 'Visão geral do sistema',
                    'url' => '/car-drive/dashboard/',
                    'icons' => array(
                        array(
                            'src' => $this->plugin_url . 'assets/icons/shortcut-dashboard.png',
                            'sizes' => '96x96'
                        )
                    )
                ),
                array(
                    'name' => 'Empresas',
                    'short_name' => 'Empresas',
                    'description' => 'Gerenciar empresas',
                    'url' => '/car-drive/empresas/',
                    'icons' => array(
                        array(
                            'src' => $this->plugin_url . 'assets/icons/shortcut-empresas.png',
                            'sizes' => '96x96'
                        )
                    )
                ),
                array(
                    'name' => 'Motoristas',
                    'short_name' => 'Motoristas',
                    'description' => 'Gerenciar motoristas',
                    'url' => '/car-drive/motoristas/',
                    'icons' => array(
                        array(
                            'src' => $this->plugin_url . 'assets/icons/shortcut-motoristas.png',
                            'sizes' => '96x96'
                        )
                    )
                )
            ),
            'prefer_related_applications' => false,
            'related_applications' => array()
        );
    }
    
    /**
     * Obter conteúdo do service worker
     */
    private function get_service_worker_content() {
        $sw_file = $this->plugin_path . 'assets/js/service-worker.js';
        
        if (file_exists($sw_file)) {
            return file_get_contents($sw_file);
        }
        
        // Retornar service worker básico se arquivo não existir
        return $this->get_basic_service_worker();
    }
    
    /**
     * Service worker básico
     */
    private function get_basic_service_worker() {
        return "
        const CACHE_NAME = 'car-drive-v" . $this->version . "';
        const STATIC_CACHE_URLS = [
            '/car-drive/dashboard/',
            '/car-drive/empresas/',
            '" . $this->plugin_url . "assets/css/mobile-fix.css',
            '" . $this->plugin_url . "assets/js/mobile-fix.js'
        ];
        
        self.addEventListener('install', function(event) {
            event.waitUntil(
                caches.open(CACHE_NAME).then(function(cache) {
                    return cache.addAll(STATIC_CACHE_URLS);
                })
            );
        });
        
        self.addEventListener('fetch', function(event) {
            if (event.request.method === 'GET') {
                event.respondWith(
                    caches.match(event.request).then(function(response) {
                        return response || fetch(event.request);
                    })
                );
            }
        });
        ";
    }
    
    /**
     * Garantir que arquivos PWA existam
     */
    public function ensure_pwa_files_exist() {
        $icons_dir = $this->plugin_path . 'assets/icons/';
        $js_dir = $this->plugin_path . 'assets/js/';
        
        // Criar diretórios se não existirem
        wp_mkdir_p($icons_dir);
        wp_mkdir_p($js_dir);
        
        // Criar service worker se não existir
        $sw_file = $js_dir . 'service-worker.js';
        if (!file_exists($sw_file)) {
            // Conteúdo do service worker será copiado do artifact
            file_put_contents($sw_file, '/* Service Worker será copiado do artifact */');
        }
        
        // Criar analytics se não existir
        $analytics_file = $js_dir . 'analytics.js';
        if (!file_exists($analytics_file)) {
            // Conteúdo do analytics será copiado do artifact
            file_put_contents($analytics_file, '/* Analytics será copiado do artifact */');
        }
        
        // Criar PWA utils
        $pwa_utils_file = $js_dir . 'pwa-utils.js';
        if (!file_exists($pwa_utils_file)) {
            file_put_contents($pwa_utils_file, $this->get_pwa_utils_content());
        }
        
        // Criar ícones placeholder se necessário
        $this->create_placeholder_icons($icons_dir);
    }
    
    /**
     * Criar ícones placeholder
     */
    private function create_placeholder_icons($icons_dir) {
        $icon_sizes = array(72, 96, 128, 144, 152, 192, 384, 512);
        
        foreach ($icon_sizes as $size) {
            $icon_file = $icons_dir . "icon-{$size}x{$size}.png";
            
            if (!file_exists($icon_file)) {
                // Criar ícone SVG simples e converter para PNG seria ideal
                // Por agora, apenas criar um arquivo vazio
                file_put_contents($icon_file, '');
            }
        }
    }
    
    /**
     * Conteúdo dos utilitários PWA
     */
    private function get_pwa_utils_content() {
        return "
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
                    background: \${status === 'online' ? '#28a745' : '#dc3545'};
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
        ";
    }
    
    /**
     * Verificar se é página Car Drive
     */
    private function is_car_drive_page() {
        $current_url = $_SERVER['REQUEST_URI'] ?? '';
        return strpos($current_url, 'car-drive') !== false;
    }
}

// Inicializar
CarDrivePWAHandler::getInstance();

?>