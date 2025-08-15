<?php
/**
 * Car Drive - Dashboard Responsivo
 */

if (!defined("ABSPATH")) {
    exit;
}

function car_drive_render_responsive_dashboard() {
    ?>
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
                        <a href="#" class="active" title="Dashboard">
                            <span class="menu-icon">📊</span>
                            <span class="menu-label">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" title="Empresas">
                            <span class="menu-icon">🏢</span>
                            <span class="menu-label">Empresas</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" title="Motoristas">
                            <span class="menu-icon">👨‍💼</span>
                            <span class="menu-label">Motoristas</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" title="Veículos">
                            <span class="menu-icon">🚗</span>
                            <span class="menu-label">Veículos</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" title="Rotas">
                            <span class="menu-icon">🗺️</span>
                            <span class="menu-label">Rotas</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Área do Usuário -->
            <div class="header-user">
                <div class="header-user-info">
                    <span class="header-user-name">Olá, Usuário</span>
                </div>
                <div class="header-user-actions">
                    <a href="#" title="Perfil do usuário">
                        <span class="user-icon">👤</span>
                        <span class="user-label">Perfil</span>
                    </a>
                    <a href="#" title="Sair do sistema">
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
                        <a href="#" class="active" title="Dashboard">
                            <span class="menu-icon">📊</span>
                            <span class="menu-label">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" title="Empresas">
                            <span class="menu-icon">🏢</span>
                            <span class="menu-label">Empresas</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" title="Motoristas">
                            <span class="menu-icon">👨‍💼</span>
                            <span class="menu-label">Motoristas</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" title="Veículos">
                            <span class="menu-icon">🚗</span>
                            <span class="menu-label">Veículos</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" title="Rotas">
                            <span class="menu-icon">🗺️</span>
                            <span class="menu-label">Rotas</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <!-- Área do usuário no mobile -->
            <div class="header-user-mobile">
                <div class="header-user-info">
                    <span class="header-user-name">Olá, Usuário</span>
                </div>
                <div class="header-user-actions">
                    <a href="#" title="Perfil do usuário">
                        <span class="user-icon">👤</span>
                        <span class="user-label">Perfil</span>
                    </a>
                    <a href="#" title="Sair do sistema">
                        <span class="user-icon">🚪</span>
                        <span class="user-label">Sair</span>
                    </a>
                </div>
            </div>
        </div>

        <main class="car-drive-main">
            <div class="dashboard-header">
                <h1>Car Drive Management</h1>
                <p>Sistema de Gestão Responsivo</p>
            </div>
            
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        <div class="card-icon">👤</div>
                        <div class="card-content">
                            <h3>0</h3>
                            <p>Motoristas</p>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        <div class="card-icon">🚗</div>
                        <div class="card-content">
                            <h3>0</h3>
                            <p>Veículos</p>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="dashboard-card-body">
                        <div class="card-icon">🗺️</div>
                        <div class="card-content">
                            <h3>0</h3>
                            <p>Rotas</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <?php
}