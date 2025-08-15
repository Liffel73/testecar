<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viagem Iniciada - <?php echo esc_html(CarDriveConfig::get('general.company_name')); ?></title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 300;
        }
        .header .subtitle {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .trip-card {
            background: linear-gradient(135deg, #e8f5e8 0%, #f0f9f0 100%);
            border-radius: 8px;
            padding: 25px;
            margin: 20px 0;
            border-left: 4px solid #28a745;
            position: relative;
        }
        .trip-card::before {
            content: '🚗';
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
        }
        .trip-card h2 {
            margin: 0 0 15px 0;
            color: #28a745;
            font-size: 20px;
        }
        .route-display {
            background: #ffffff;
            border: 2px solid #28a745;
            border-radius: 8px;
            padding: 20px;
            margin: 15px 0;
            text-align: center;
            position: relative;
        }
        .route-display .route-text {
            font-size: 18px;
            font-weight: 600;
            color: #28a745;
        }
        .route-display .route-arrow {
            margin: 0 10px;
            color: #007cba;
            font-size: 20px;
        }
        .live-status {
            background: #28a745;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            margin: 10px 0;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
        .driver-info {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .driver-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #007cba, #28a745);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        .driver-details h3 {
            margin: 0 0 5px 0;
            color: #333;
        }
        .driver-details p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .detail-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border-left: 3px solid #28a745;
        }
        .detail-item .label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .detail-item .value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        .tracking-section {
            background: #e3f2fd;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .tracking-section h3 {
            margin: 0 0 15px 0;
            color: #1976d2;
        }
        .action-button {
            display: inline-block;
            background: #28a745;
            color: #ffffff;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 10px;
            transition: background-color 0.3s ease;
        }
        .action-button:hover {
            background: #1e7e34;
            color: #ffffff;
        }
        .action-button.secondary {
            background: #007cba;
        }
        .action-button.secondary:hover {
            background: #005a87;
        }
        .footer {
            background: #343a40;
            color: #ffffff;
            padding: 20px;
            text-align: center;
            font-size: 14px;
        }
        .footer a {
            color: #adb5bd;
        }
        @media only screen and (max-width: 600px) {
            .container {
                margin: 0;
                border-radius: 0;
            }
            .content {
                padding: 20px;
            }
            .detail-grid {
                grid-template-columns: 1fr;
            }
            .driver-info {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🚗 Viagem Iniciada!</h1>
            <p class="subtitle">Sua viagem começou agora</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Live Status -->
            <div style="text-align: center;">
                <div class="live-status">🔴 AO VIVO</div>
            </div>

            <!-- Trip Card -->
            <div class="trip-card">
                <h2>Detalhes da Viagem</h2>
                
                <!-- Route Display -->
                <div class="route-display">
                    <div class="route-text">
                        <?php echo esc_html($route_origin ?? 'Origem'); ?>
                        <span class="route-arrow">→</span>
                        <?php echo esc_html($route_destination ?? 'Destino'); ?>
                    </div>
                </div>

                <!-- Trip Details Grid -->
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="label">Rota</div>
                        <div class="value">#<?php echo esc_html($route_id ?? 'N/A'); ?></div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="label">Início</div>
                        <div class="value"><?php echo date('H:i'); ?></div>
                    </div>
                    
                    <?php if (isset($estimated_arrival)): ?>
                    <div class="detail-item">
                        <div class="label">Chegada Prevista</div>
                        <div class="value"><?php echo esc_html($estimated_arrival); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($estimated_duration)): ?>
                    <div class="detail-item">
                        <div class="label">Duração Estimada</div>
                        <div class="value"><?php echo esc_html($estimated_duration); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Driver Information -->
            <div class="driver-info">
                <div class="driver-avatar">
                    <?php echo substr($driver_name ?? 'M', 0, 1); ?>
                </div>
                <div class="driver-details">
                    <h3><?php echo esc_html($driver_name ?? 'Motorista não informado'); ?></h3>
                    <p>Motorista Profissional</p>
                    <?php if (isset($driver_phone)): ?>
                    <p>📞 <?php echo esc_html($driver_phone); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Vehicle Information -->
            <?php if (isset($vehicle_plate) || isset($vehicle_model)): ?>
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px; padding: 15px; margin: 20px 0;">
                <h3 style="margin: 0 0 10px 0; color: #856404;">🚙 Veículo</h3>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <?php if (isset($vehicle_model)): ?>
                        <p style="margin: 0; color: #856404; font-weight: 600;"><?php echo esc_html($vehicle_model); ?></p>
                        <?php endif; ?>
                        <?php if (isset($vehicle_plate)): ?>
                        <p style="margin: 0; color: #856404;">Placa: <?php echo esc_html($vehicle_plate); ?></p>
                        <?php endif; ?>
                    </div>
                    <div style="font-size: 24px;">🚗</div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tracking Section -->
            <div class="tracking-section">
                <h3>📍 Acompanhe sua viagem</h3>
                <p>Você pode acompanhar o progresso da sua viagem em tempo real através do nosso sistema.</p>
                
                <div style="margin: 20px 0;">
                    <a href="<?php echo home_url('/car-drive/tracking/' . ($route_id ?? '')); ?>" class="action-button">
                        📱 Rastrear Viagem
                    </a>
                    
                    <?php if (isset($driver_phone)): ?>
                    <a href="tel:<?php echo esc_attr($driver_phone); ?>" class="action-button secondary">
                        📞 Ligar para Motorista
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Important Information -->
            <div style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 6px; padding: 15px; margin: 20px 0;">
                <h3 style="margin: 0 0 10px 0; color: #155724;">✅ Informações Importantes:</h3>
                <ul style="margin: 0; padding-left: 20px; color: #155724;">
                    <li>O motorista está a caminho do ponto de embarque</li>
                    <li>Tenha seus documentos em mãos</li>
                    <li>Em caso de atraso, você será notificado</li>
                    <li>Para emergências, ligue para nossa central</li>
                </ul>
            </div>

            <!-- Safety Message -->
            <div style="background: #e3f2fd; border-radius: 6px; padding: 20px; margin: 20px 0; text-align: center;">
                <h3 style="margin: 0 0 15px 0; color: #1976d2;">🛡️ Sua Segurança é Nossa Prioridade</h3>
                <p style="margin: 0; color: #1976d2;">
                    Todos os nossos motoristas são treinados e habilitados. 
                    Os veículos passam por manutenção regular e inspeção de segurança.
                </p>
            </div>

            <!-- Emergency Contact -->
            <div style="background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 6px; padding: 15px; margin: 20px 0; text-align: center;">
                <p style="margin: 0; color: #721c24;">
                    <strong>🚨 Central de Emergência 24h:</strong><br>
                    <a href="tel:+551199999999" style="color: #721c24; font-weight: 600;">(11) 99999-9999</a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong><?php echo esc_html(CarDriveConfig::get('general.company_name')); ?></strong></p>
            <p>Transporte seguro e confiável</p>
            
            <div style="margin: 15px 0;">
                <a href="<?php echo home_url('/car-drive'); ?>">Portal</a> •
                <a href="<?php echo home_url('/car-drive/suporte'); ?>">Suporte</a> •
                <a href="tel:+551199999999">Emergência</a>
            </div>
            
            <p style="font-size: 12px; opacity: 0.8; margin-top: 15px;">
                Tenha uma viagem segura e agradável!<br>
                <a href="#" style="color: #adb5bd;">Avaliar esta viagem</a>
            </p>
        </div>
    </div>
</body>
</html>
