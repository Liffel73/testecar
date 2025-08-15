<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Reserva - <?php echo esc_html(CarDriveConfig::get('general.company_name')); ?></title>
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
            background: linear-gradient(135deg, #007cba 0%, #005a87 100%);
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
        .booking-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #007cba;
        }
        .booking-card h2 {
            margin: 0 0 15px 0;
            color: #007cba;
            font-size: 20px;
        }
        .booking-details {
            display: grid;
            gap: 10px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #495057;
        }
        .detail-value {
            color: #212529;
        }
        .route-display {
            background: #ffffff;
            border: 2px solid #007cba;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            text-align: center;
        }
        .route-display .route-text {
            font-size: 18px;
            font-weight: 600;
            color: #007cba;
        }
        .route-display .route-arrow {
            margin: 0 10px;
            color: #28a745;
        }
        .action-button {
            display: inline-block;
            background: #007cba;
            color: #ffffff;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
            transition: background-color 0.3s ease;
        }
        .action-button:hover {
            background: #005a87;
            color: #ffffff;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-new {
            background: #d4edda;
            color: #155724;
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
        .social-links {
            margin: 15px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #adb5bd;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .container {
                margin: 0;
                border-radius: 0;
            }
            .content {
                padding: 20px;
            }
            .detail-row {
                flex-direction: column;
                gap: 5px;
            }
            .route-display .route-text {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><?php echo esc_html(CarDriveConfig::get('general.company_name')); ?></h1>
            <p class="subtitle">Sistema de Gestão de Transportes</p>
        </div>

        <!-- Content -->
        <div class="content">
            <h1>🎉 Nova Reserva Criada!</h1>
            <p>Uma nova reserva foi registrada no sistema e aguarda confirmação.</p>

            <!-- Booking Card -->
            <div class="booking-card">
                <h2>Detalhes da Reserva #<?php echo esc_html($booking_id ?? 'N/A'); ?></h2>
                
                <!-- Route Display -->
                <div class="route-display">
                    <div class="route-text">
                        <?php echo esc_html($origin ?? 'Origem não informada'); ?>
                        <span class="route-arrow">→</span>
                        <?php echo esc_html($destination ?? 'Destino não informado'); ?>
                    </div>
                </div>

                <!-- Booking Details -->
                <div class="booking-details">
                    <div class="detail-row">
                        <span class="detail-label">Cliente:</span>
                        <span class="detail-value"><?php echo esc_html($customer_name ?? 'Não informado'); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Data/Hora:</span>
                        <span class="detail-value"><?php echo esc_html($date ?? 'Não informada'); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value">
                            <span class="status-badge status-new">Nova</span>
                        </span>
                    </div>
                    
                    <?php if (isset($passengers_count)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Passageiros:</span>
                        <span class="detail-value"><?php echo esc_html($passengers_count); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($estimated_price)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Valor Estimado:</span>
                        <span class="detail-value"><?php echo esc_html($estimated_price); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="detail-row">
                        <span class="detail-label">Criada em:</span>
                        <span class="detail-value"><?php echo date('d/m/Y H:i'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Observations -->
            <?php if (isset($observations) && !empty($observations)): ?>
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px; padding: 15px; margin: 20px 0;">
                <h3 style="margin: 0 0 10px 0; color: #856404;">📝 Observações:</h3>
                <p style="margin: 0; color: #856404;"><?php echo esc_html($observations); ?></p>
            </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?php echo home_url('/car-drive/reservas/view/' . ($booking_id ?? '')); ?>" class="action-button">
                    Ver Reserva Completa
                </a>
            </div>

            <!-- Next Steps -->
            <div style="background: #e3f2fd; border-radius: 6px; padding: 20px; margin: 20px 0;">
                <h3 style="margin: 0 0 15px 0; color: #1976d2;">📋 Próximos Passos:</h3>
                <ul style="margin: 0; padding-left: 20px; color: #1976d2;">
                    <li>Confirmar disponibilidade do motorista</li>
                    <li>Verificar disponibilidade do veículo</li>
                    <li>Confirmar a reserva com o cliente</li>
                    <li>Agendar a viagem no sistema</li>
                </ul>
            </div>

            <!-- Important Notice -->
            <div style="background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 6px; padding: 15px; margin: 20px 0;">
                <p style="margin: 0; color: #721c24;">
                    <strong>⚠️ Importante:</strong> Esta reserva precisa ser confirmada o mais breve possível. 
                    Entre em contato com o cliente para confirmar todos os detalhes.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong><?php echo esc_html(CarDriveConfig::get('general.company_name')); ?></strong></p>
            <p><?php echo esc_html(CarDriveConfig::get('general.company_email')); ?></p>
            
            <div class="social-links">
                <a href="<?php echo home_url('/car-drive'); ?>">Portal</a> •
                <a href="<?php echo home_url('/car-drive/contato'); ?>">Contato</a> •
                <a href="<?php echo home_url('/car-drive/suporte'); ?>">Suporte</a>
            </div>
            
            <p style="font-size: 12px; opacity: 0.8; margin-top: 15px;">
                Esta é uma mensagem automática do sistema Car Drive Management.<br>
                Se você não deseja mais receber estas notificações, 
                <a href="#" style="color: #adb5bd;">clique aqui para cancelar</a>.
            </p>
        </div>
    </div>
</body>
</html>
