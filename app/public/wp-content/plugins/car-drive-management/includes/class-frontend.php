<?php
/**
 * Frontend handling class for Car Drive Management System
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveFrontend
{
    private $current_page;
    private $current_action;
    private $current_id;
    
    public function __construct()
    {
        $this->current_page = get_query_var('car_drive_page', 'dashboard');
        $this->current_action = get_query_var('car_drive_action', '');
        $this->current_id = get_query_var('car_drive_id', '');
    }
    
    public function handle_request()
    {
        // Check if user is logged in
        if (!is_user_logged_in()) {
            $this->render_login_page();
            return;
        }
        
        // Check user permissions
        if (!$this->user_has_access()) {
            wp_die('Você não tem permissão para acessar esta página.');
        }
        
        // Route to appropriate page
        $this->route_request();
    }
    
    private function user_has_access()
    {
        $user = wp_get_current_user();
        
        // Check if user has any car drive capabilities
        if (current_user_can('car_drive_full_access') || 
            current_user_can('car_drive_limited_access') || 
            current_user_can('car_drive_driver_access')) {
            return true;
        }
        
        return false;
    }
    
    private function route_request()
    {
        switch ($this->current_page) {
            case 'dashboard':
                $this->render_dashboard();
                break;
            case 'empresas':
                $this->render_empresas();
                break;
            case 'motoristas':
                $this->render_motoristas();
                break;
            case 'veiculos':
                $this->render_veiculos();
                break;
            case 'passageiros':
                $this->render_passageiros();
                break;
            case 'rotas':
                $this->render_rotas();
                break;
            case 'orcamentos':
                $this->render_orcamentos();
                break;
            case 'relatorios':
                $this->render_relatorios();
                break;
            case 'perfil':
                $this->render_perfil();
                break;
            default:
                $this->render_404();
                break;
        }
    }
    
    private function render_login_page()
    {
        $this->render_header();
        include CAR_DRIVE_PLUGIN_PATH . 'templates/login.php';
        $this->render_footer();
    }
    
    private function render_dashboard()
    {
        $this->render_header();
        include CAR_DRIVE_PLUGIN_PATH . 'templates/dashboard.php';
        $this->render_footer();
    }
    
    private function render_empresas()
    {
        $this->render_header();
        
        switch ($this->current_action) {
            case 'create':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/empresas/create.php';
                break;
            case 'edit':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/empresas/edit.php';
                break;
            case 'view':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/empresas/view.php';
                break;
            default:
                include CAR_DRIVE_PLUGIN_PATH . 'templates/empresas/list.php';
                break;
        }
        
        $this->render_footer();
    }
    
    private function render_motoristas()
    {
        $this->render_header();
        
        switch ($this->current_action) {
            case 'create':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/motoristas/create.php';
                break;
            case 'edit':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/motoristas/edit.php';
                break;
            case 'view':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/motoristas/view.php';
                break;
            default:
                include CAR_DRIVE_PLUGIN_PATH . 'templates/motoristas/list.php';
                break;
        }
        
        $this->render_footer();
    }
    
    private function render_veiculos()
    {
        $this->render_header();
        
        switch ($this->current_action) {
            case 'create':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/veiculos/create.php';
                break;
            case 'edit':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/veiculos/edit.php';
                break;
            case 'view':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/veiculos/view.php';
                break;
            default:
                include CAR_DRIVE_PLUGIN_PATH . 'templates/veiculos/list.php';
                break;
        }
        
        $this->render_footer();
    }
    
    private function render_passageiros()
    {
        $this->render_header();
        
        switch ($this->current_action) {
            case 'create':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/passageiros/create.php';
                break;
            case 'edit':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/passageiros/edit.php';
                break;
            case 'view':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/passageiros/view.php';
                break;
            case 'import':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/passageiros/import.php';
                break;
            default:
                include CAR_DRIVE_PLUGIN_PATH . 'templates/passageiros/list.php';
                break;
        }
        
        $this->render_footer();
    }
    
    private function render_rotas()
    {
        $this->render_header();
        
        switch ($this->current_action) {
            case 'create':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/rotas/create.php';
                break;
            case 'edit':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/rotas/edit.php';
                break;
            case 'view':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/rotas/view.php';
                break;
            default:
                include CAR_DRIVE_PLUGIN_PATH . 'templates/rotas/list.php';
                break;
        }
        
        $this->render_footer();
    }
    
    private function render_orcamentos()
    {
        $this->render_header();
        
        switch ($this->current_action) {
            case 'create':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/orcamentos/create.php';
                break;
            case 'edit':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/orcamentos/edit.php';
                break;
            case 'view':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/orcamentos/view.php';
                break;
            case 'pdf':
                include CAR_DRIVE_PLUGIN_PATH . 'templates/orcamentos/pdf.php';
                break;
            default:
                include CAR_DRIVE_PLUGIN_PATH . 'templates/orcamentos/list.php';
                break;
        }
        
        $this->render_footer();
    }
    
    private function render_relatorios()
    {
        $this->render_header();
        include CAR_DRIVE_PLUGIN_PATH . 'templates/relatorios.php';
        $this->render_footer();
    }
    
    private function render_perfil()
    {
        $this->render_header();
        include CAR_DRIVE_PLUGIN_PATH . 'templates/perfil.php';
        $this->render_footer();
    }
    
    private function render_404()
    {
        $this->render_header();
        echo '<div class="car-drive-404"><h1>Página não encontrada</h1><p>A página solicitada não existe.</p></div>';
        $this->render_footer();
    }
    
    private function render_header()
    {
        ?>
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Car Drive Management System</title>
            <?php wp_head(); ?>
        </head>
        <body class="car-drive-body car-drive-page car-drive-<?php echo esc_attr($this->current_page); ?>">
            <?php if (is_user_logged_in() && $this->user_has_access()): ?>
            <div class="car-drive-app">
                <!-- Car Drive Header Moderno -->
                <header class="car-drive-header">
                    <!-- Logo/Brand -->
                    <div class="header-brand">
                        <h1>Car Drive</h1>
                    </div>

                    <!-- Navegação Desktop -->
                    <nav class="header-nav">
                        <ul class="header-menu">
                            <li>
                                <a href="<?php echo home_url('/car-drive/dashboard'); ?>" 
                                   class="<?php echo $this->current_page === 'dashboard' ? 'active' : ''; ?>"
                                   title="Dashboard">
                                    <span class="menu-icon">📊</span>
                                    <span class="menu-label">Dashboard</span>
                                </a>
                            </li>
                            <?php if (current_user_can('car_drive_full_access') || current_user_can('car_drive_limited_access')): ?>
                            <li>
                                <a href="<?php echo home_url('/car-drive/empresas'); ?>" 
                                   class="<?php echo $this->current_page === 'empresas' ? 'active' : ''; ?>"
                                   title="Empresas">
                                    <span class="menu-icon">🏢</span>
                                    <span class="menu-label">Empresas</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/car-drive/motoristas'); ?>" 
                                   class="<?php echo $this->current_page === 'motoristas' ? 'active' : ''; ?>"
                                   title="Motoristas">
                                    <span class="menu-icon">👨‍💼</span>
                                    <span class="menu-label">Motoristas</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/car-drive/veiculos'); ?>" 
                                   class="<?php echo $this->current_page === 'veiculos' ? 'active' : ''; ?>"
                                   title="Veículos">
                                    <span class="menu-icon">🚗</span>
                                    <span class="menu-label">Veículos</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/car-drive/passageiros'); ?>" 
                                   class="<?php echo $this->current_page === 'passageiros' ? 'active' : ''; ?>"
                                   title="Passageiros">
                                    <span class="menu-icon">👥</span>
                                    <span class="menu-label">Passageiros</span>
                                </a>
                            </li>
                            <?php endif; ?>
                            <li>
                                <a href="<?php echo home_url('/car-drive/rotas'); ?>" 
                                   class="<?php echo $this->current_page === 'rotas' ? 'active' : ''; ?>"
                                   title="Rotas">
                                    <span class="menu-icon">🗺️</span>
                                    <span class="menu-label">Rotas</span>
                                </a>
                            </li>
                            <?php if (current_user_can('car_drive_full_access') || current_user_can('car_drive_limited_access')): ?>
                            <li>
                                <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" 
                                   class="<?php echo $this->current_page === 'orcamentos' ? 'active' : ''; ?>"
                                   title="Orçamentos">
                                    <span class="menu-icon">💰</span>
                                    <span class="menu-label">Orçamentos</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/car-drive/relatorios'); ?>" 
                                   class="<?php echo $this->current_page === 'relatorios' ? 'active' : ''; ?>"
                                   title="Relatórios">
                                    <span class="menu-icon">📈</span>
                                    <span class="menu-label">Relatórios</span>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </nav>

                    <!-- Área do Usuário -->
                    <div class="header-user">
                        <div class="header-user-info">
                            <span class="header-user-name">Olá, <?php echo wp_get_current_user()->display_name; ?></span>
                        </div>
                        <div class="header-user-actions">
                            <a href="<?php echo home_url('/car-drive/perfil'); ?>" 
                               title="Perfil do usuário">
                                <span class="user-icon">👤</span>
                                <span class="user-label">Perfil</span>
                            </a>
                            <a href="<?php echo wp_logout_url(home_url('/car-drive')); ?>" 
                               title="Sair do sistema"
                               onclick="return confirm('Tem certeza que deseja sair?');">
                                <span class="user-icon">🚪</span>
                                <span class="user-label">Sair</span>
                            </a>
                        </div>
                    </div>

                    <!-- Botão Mobile -->
                    <button class="header-mobile-toggle" 
                            aria-expanded="false" 
                            aria-label="Abrir menu"
                            aria-controls="header-mobile-menu">
                        <span class="toggle-icon">☰</span>
                    </button>
                </header>

                <!-- Menu Mobile -->
                <div class="header-mobile-menu" id="header-mobile-menu" aria-hidden="true">
                    <nav class="header-nav">
                        <ul class="header-menu">
                            <li>
                                <a href="<?php echo home_url('/car-drive/dashboard'); ?>" 
                                   class="<?php echo $this->current_page === 'dashboard' ? 'active' : ''; ?>"
                                   title="Dashboard">
                                    <span class="menu-icon">📊</span>
                                    <span class="menu-label">Dashboard</span>
                                </a>
                            </li>
                            <?php if (current_user_can('car_drive_full_access') || current_user_can('car_drive_limited_access')): ?>
                            <li>
                                <a href="<?php echo home_url('/car-drive/empresas'); ?>" 
                                   class="<?php echo $this->current_page === 'empresas' ? 'active' : ''; ?>"
                                   title="Empresas">
                                    <span class="menu-icon">🏢</span>
                                    <span class="menu-label">Empresas</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/car-drive/motoristas'); ?>" 
                                   class="<?php echo $this->current_page === 'motoristas' ? 'active' : ''; ?>"
                                   title="Motoristas">
                                    <span class="menu-icon">👨‍💼</span>
                                    <span class="menu-label">Motoristas</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/car-drive/veiculos'); ?>" 
                                   class="<?php echo $this->current_page === 'veiculos' ? 'active' : ''; ?>"
                                   title="Veículos">
                                    <span class="menu-icon">🚗</span>
                                    <span class="menu-label">Veículos</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/car-drive/passageiros'); ?>" 
                                   class="<?php echo $this->current_page === 'passageiros' ? 'active' : ''; ?>"
                                   title="Passageiros">
                                    <span class="menu-icon">👥</span>
                                    <span class="menu-label">Passageiros</span>
                                </a>
                            </li>
                            <?php endif; ?>
                            <li>
                                <a href="<?php echo home_url('/car-drive/rotas'); ?>" 
                                   class="<?php echo $this->current_page === 'rotas' ? 'active' : ''; ?>"
                                   title="Rotas">
                                    <span class="menu-icon">🗺️</span>
                                    <span class="menu-label">Rotas</span>
                                </a>
                            </li>
                            <?php if (current_user_can('car_drive_full_access') || current_user_can('car_drive_limited_access')): ?>
                            <li>
                                <a href="<?php echo home_url('/car-drive/orcamentos'); ?>" 
                                   class="<?php echo $this->current_page === 'orcamentos' ? 'active' : ''; ?>"
                                   title="Orçamentos">
                                    <span class="menu-icon">💰</span>
                                    <span class="menu-label">Orçamentos</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/car-drive/relatorios'); ?>" 
                                   class="<?php echo $this->current_page === 'relatorios' ? 'active' : ''; ?>"
                                   title="Relatórios">
                                    <span class="menu-icon">📈</span>
                                    <span class="menu-label">Relatórios</span>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    
                    <!-- Área do usuário no mobile -->
                    <div class="header-user-mobile">
                        <div class="header-user-info">
                            <span class="header-user-name">Olá, <?php echo wp_get_current_user()->display_name; ?></span>
                        </div>
                        <div class="header-user-actions">
                            <a href="<?php echo home_url('/car-drive/perfil'); ?>" 
                               title="Perfil do usuário">
                                <span class="user-icon">👤</span>
                                <span class="user-label">Perfil</span>
                            </a>
                            <a href="<?php echo wp_logout_url(home_url('/car-drive')); ?>" 
                               title="Sair do sistema"
                               onclick="return confirm('Tem certeza que deseja sair?');">
                                <span class="user-icon">🚪</span>
                                <span class="user-label">Sair</span>
                            </a>
                        </div>
                    </div>
                </div>

                <main class="car-drive-main">
            <?php endif; ?>
        <?php
    }
    
    private function render_footer()
    {
        ?>
        <?php if (is_user_logged_in() && $this->user_has_access()): ?>
                </main>
            </div>
        <?php endif; ?>
            <?php wp_footer(); ?>
        </body>
        </html>
        <?php
    }
    
    public function get_current_page()
    {
        return $this->current_page;
    }
    
    public function get_current_action()
    {
        return $this->current_action;
    }
    
    public function get_current_id()
    {
        return $this->current_id;
    }
}
