<?php
/**
 * Car Drive - Header Moderno Template
 * Versão 1.0 - Template do header responsivo
 */

// Prevenir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Obter informações do usuário atual
$current_user = wp_get_current_user();
$user_name = $current_user->display_name ?: $current_user->user_login;
$user_avatar = get_avatar_url($current_user->ID, 32);

// Obter URL atual para destacar menu ativo
$current_url = $_SERVER['REQUEST_URI'];
$current_page = basename(parse_url($current_url, PHP_URL_PATH));

// Definir itens do menu
$menu_items = [
    'dashboard' => [
        'url' => home_url('/car-drive/dashboard'),
        'label' => 'Dashboard',
        'icon' => '📊'
    ],
    'empresas' => [
        'url' => home_url('/car-drive/empresas'),
        'label' => 'Empresas',
        'icon' => '🏢'
    ],
    'motoristas' => [
        'url' => home_url('/car-drive/motoristas'),
        'label' => 'Motoristas',
        'icon' => '👨‍💼'
    ],
    'veiculos' => [
        'url' => home_url('/car-drive/veiculos'),
        'label' => 'Veículos',
        'icon' => '🚗'
    ],
    'passageiros' => [
        'url' => home_url('/car-drive/passageiros'),
        'label' => 'Passageiros',
        'icon' => '👥'
    ],
    'rotas' => [
        'url' => home_url('/car-drive/rotas'),
        'label' => 'Rotas',
        'icon' => '🗺️'
    ],
    'orcamentos' => [
        'url' => home_url('/car-drive/orcamentos'),
        'label' => 'Orçamentos',
        'icon' => '💰'
    ],
    'relatorios' => [
        'url' => home_url('/car-drive/relatorios'),
        'label' => 'Relatórios',
        'icon' => '📈'
    ]
];

// Função para verificar se o item está ativo
function is_menu_item_active($item_key, $current_page) {
    if ($item_key === 'dashboard' && $current_page === 'car-drive') {
        return true;
    }
    return strpos($current_page, $item_key) !== false;
}
?>

<!-- Car Drive Header Moderno -->
<header class="car-drive-header">
    <!-- Logo/Brand -->
    <div class="header-brand">
        <h1>Car Drive</h1>
    </div>

    <!-- Navegação Desktop -->
    <nav class="header-nav">
        <ul class="header-menu">
            <?php foreach ($menu_items as $key => $item): ?>
                <li>
                    <a href="<?php echo esc_url($item['url']); ?>" 
                       class="<?php echo is_menu_item_active($key, $current_page) ? 'active' : ''; ?>"
                       title="<?php echo esc_attr($item['label']); ?>">
                        <span class="menu-icon"><?php echo $item['icon']; ?></span>
                        <span class="menu-label"><?php echo esc_html($item['label']); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Área do Usuário -->
    <div class="header-user">
        <div class="header-user-info">
            <span class="header-user-name">Olá, <?php echo esc_html($user_name); ?></span>
        </div>
        <div class="header-user-actions">
            <a href="<?php echo esc_url(home_url('/car-drive/perfil')); ?>" 
               title="Perfil do usuário">
                <span class="user-icon">👤</span>
                <span class="user-label">Perfil</span>
            </a>
            <a href="<?php echo esc_url(wp_logout_url(home_url('/car-drive'))); ?>" 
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
            <?php foreach ($menu_items as $key => $item): ?>
                <li>
                    <a href="<?php echo esc_url($item['url']); ?>" 
                       class="<?php echo is_menu_item_active($key, $current_page) ? 'active' : ''; ?>"
                       title="<?php echo esc_attr($item['label']); ?>">
                        <span class="menu-icon"><?php echo $item['icon']; ?></span>
                        <span class="menu-label"><?php echo esc_html($item['label']); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    
    <!-- Área do usuário no mobile -->
    <div class="header-user-mobile">
        <div class="header-user-info">
            <span class="header-user-name">Olá, <?php echo esc_html($user_name); ?></span>
        </div>
        <div class="header-user-actions">
            <a href="<?php echo esc_url(home_url('/car-drive/perfil')); ?>" 
               title="Perfil do usuário">
                <span class="user-icon">👤</span>
                <span class="user-label">Perfil</span>
            </a>
            <a href="<?php echo esc_url(wp_logout_url(home_url('/car-drive'))); ?>" 
               title="Sair do sistema"
               onclick="return confirm('Tem certeza que deseja sair?');">
                <span class="user-icon">🚪</span>
                <span class="user-label">Sair</span>
            </a>
        </div>
    </div>
</div>

<!-- Script para inicializar o header -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Verificar se o script do header já foi carregado
    if (typeof CarDriveHeader !== 'undefined') {
        new CarDriveHeader();
    } else {
        console.warn('Car Drive Header: Script não encontrado');
    }
});
</script> 