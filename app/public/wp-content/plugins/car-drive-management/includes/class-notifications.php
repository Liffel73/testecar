<?php
/**
 * Car Drive Management System - Notification System
 * Complete notification and alert management system
 */

if (!defined('ABSPATH')) {
    exit;
}

class CarDriveNotifications
{
    private static $instance = null;
    private static $notification_types = array();
    private static $notification_queue = array();
    
    /**
     * Singleton instance
     */
    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct()
    {
        $this->init_notification_types();
        $this->init_hooks();
    }
    
    /**
     * Initialize notification types
     */
    private function init_notification_types()
    {
        self::$notification_types = array(
            'booking_created' => array(
                'title' => 'Nova Reserva',
                'description' => 'Uma nova reserva foi criada',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => true
            ),
            'booking_confirmed' => array(
                'title' => 'Reserva Confirmada',
                'description' => 'Reserva foi confirmada',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => true,
                'supports_push' => true
            ),
            'booking_cancelled' => array(
                'title' => 'Reserva Cancelada',
                'description' => 'Reserva foi cancelada',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => true
            ),
            'route_started' => array(
                'title' => 'Rota Iniciada',
                'description' => 'Motorista iniciou a rota',
                'default_enabled' => true,
                'supports_email' => false,
                'supports_sms' => true,
                'supports_push' => true
            ),
            'route_completed' => array(
                'title' => 'Rota Concluída',
                'description' => 'Rota foi finalizada com sucesso',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => true,
                'supports_push' => true
            ),
            'payment_received' => array(
                'title' => 'Pagamento Recebido',
                'description' => 'Pagamento foi processado',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => true
            ),
            'payment_failed' => array(
                'title' => 'Falha no Pagamento',
                'description' => 'Pagamento não foi processado',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => true
            ),
            'maintenance_due' => array(
                'title' => 'Manutenção Vencida',
                'description' => 'Veículo precisa de manutenção',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => true
            ),
            'document_expiring' => array(
                'title' => 'Documento Vencendo',
                'description' => 'CNH ou documento está vencendo',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => true
            ),
            'system_error' => array(
                'title' => 'Erro do Sistema',
                'description' => 'Erro crítico detectado',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => false
            ),
            'backup_completed' => array(
                'title' => 'Backup Concluído',
                'description' => 'Backup automático foi criado',
                'default_enabled' => false,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => false
            ),
            'backup_failed' => array(
                'title' => 'Falha no Backup',
                'description' => 'Backup automático falhou',
                'default_enabled' => true,
                'supports_email' => true,
                'supports_sms' => false,
                'supports_push' => false
            )
        );
        
        // Allow customization
        self::$notification_types = apply_filters('car_drive_notification_types', self::$notification_types);
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks()
    {
        // AJAX handlers
        add_action('wp_ajax_car_drive_get_notifications', array($this, 'ajax_get_notifications'));
        add_action('wp_ajax_car_drive_mark_notification_read', array($this, 'ajax_mark_notification_read'));
        add_action('wp_ajax_car_drive_clear_all_notifications', array($this, 'ajax_clear_all_notifications'));
        
        // Cron jobs
        add_action('car_drive_send_notification_queue', array($this, 'process_notification_queue'));
        add_action('car_drive_check_maintenance_alerts', array($this, 'check_maintenance_alerts'));
        add_action('car_drive_check_document_expiry', array($this, 'check_document_expiry'));
        
        // Schedule cron jobs
        if (!wp_next_scheduled('car_drive_send_notification_queue')) {
            wp_schedule_event(time(), 'hourly', 'car_drive_send_notification_queue');
        }
        
        if (!wp_next_scheduled('car_drive_check_maintenance_alerts')) {
            wp_schedule_event(time(), 'daily', 'car_drive_check_maintenance_alerts');
        }
        
        if (!wp_next_scheduled('car_drive_check_document_expiry')) {
            wp_schedule_event(time(), 'daily', 'car_drive_check_document_expiry');
        }
        
        // Application event hooks
        add_action('car_drive_booking_created', array($this, 'on_booking_created'), 10, 2);
        add_action('car_drive_booking_confirmed', array($this, 'on_booking_confirmed'), 10, 2);
        add_action('car_drive_route_started', array($this, 'on_route_started'), 10, 2);
        add_action('car_drive_route_completed', array($this, 'on_route_completed'), 10, 2);
        add_action('car_drive_payment_received', array($this, 'on_payment_received'), 10, 2);
        add_action('car_drive_system_error', array($this, 'on_system_error'), 10, 2);
        
        CarDriveErrorHandler::debug('Notification system hooks initialized');
    }
    
    /**
     * Send notification
     */
    public function send($type, $recipients, $data = array(), $priority = 'normal')
    {
        if (!isset(self::$notification_types[$type])) {
            CarDriveErrorHandler::warning("Unknown notification type: {$type}");
            return false;
        }
        
        $notification_config = self::$notification_types[$type];
        
        // Check if notification type is enabled
        if (!$this->is_notification_enabled($type)) {
            CarDriveErrorHandler::debug("Notification type disabled: {$type}");
            return false;
        }
        
        $notification = array(
            'id' => uniqid('notif_'),
            'type' => $type,
            'title' => $notification_config['title'],
            'recipients' => $this->normalize_recipients($recipients),
            'data' => $data,
            'priority' => $priority,
            'created_at' => current_time('mysql'),
            'status' => 'pending'
        );
        
        // Process immediately for high priority
        if ($priority === 'high') {
            return $this->process_notification($notification);
        } else {
            // Add to queue for later processing
            return $this->queue_notification($notification);
        }
    }
    
    /**
     * Process notification immediately
     */
    private function process_notification($notification)
    {
        $type_config = self::$notification_types[$notification['type']];
        $sent_channels = array();
        $errors = array();
        
        foreach ($notification['recipients'] as $recipient) {
            // Determine preferred channels
            $channels = $this->get_recipient_channels($recipient, $type_config);
            
            foreach ($channels as $channel) {
                try {
                    $method = "send_via_{$channel}";
                    if (method_exists($this, $method)) {
                        $result = $this->$method($notification, $recipient);
                        if ($result) {
                            $sent_channels[] = $channel;
                        }
                    }
                } catch (Exception $e) {
                    $errors[] = "Failed to send via {$channel}: " . $e->getMessage();
                    CarDriveErrorHandler::error("Notification send error", array(
                        'channel' => $channel,
                        'error' => $e->getMessage(),
                        'notification_id' => $notification['id']
                    ));
                }
            }
        }
        
        // Store notification in database
        $this->store_notification($notification, $sent_channels, $errors);
        
        // Log result
        if (!empty($sent_channels)) {
            CarDriveErrorHandler::info("Notification sent successfully", array(
                'type' => $notification['type'],
                'channels' => $sent_channels,
                'recipients_count' => count($notification['recipients'])
            ));
        }
        
        return array(
            'success' => !empty($sent_channels),
            'channels' => $sent_channels,
            'errors' => $errors
        );
    }
    
    /**
     * Send via email
     */
    private function send_via_email($notification, $recipient)
    {
        $type_config = self::$notification_types[$notification['type']];
        
        $subject = $this->parse_template($type_config['title'], $notification['data']);
        $message = $this->get_email_template($notification['type'], $notification['data']);
        
        $headers = array();
        $headers[] = 'Content-Type: text/html; charset=UTF-8';
        $headers[] = 'From: ' . CarDriveConfig::get('email.from_name') . ' <' . CarDriveConfig::get('email.from_email') . '>';
        
        // Add custom headers
        $headers = apply_filters('car_drive_notification_email_headers', $headers, $notification);
        
        $result = wp_mail($recipient['email'], $subject, $message, $headers);
        
        if (!$result) {
            throw new Exception('wp_mail failed');
        }
        
        return true;
    }
    
    /**
     * Send via SMS (placeholder for SMS integration)
     */
    private function send_via_sms($notification, $recipient)
    {
        // This would integrate with SMS providers like Twilio, Nexmo, etc.
        // For now, just log the attempt
        
        if (empty($recipient['phone'])) {
            throw new Exception('No phone number provided');
        }
        
        $message = $this->get_sms_template($notification['type'], $notification['data']);
        
        // Apply filters for SMS integration
        $result = apply_filters('car_drive_send_sms', false, $recipient['phone'], $message, $notification);
        
        if (!$result) {
            throw new Exception('SMS provider not configured');
        }
        
        return true;
    }
    
    /**
     * Send via push notification (placeholder)
     */
    private function send_via_push($notification, $recipient)
    {
        // This would integrate with push notification services
        // For now, store as in-app notification
        
        if (empty($recipient['user_id'])) {
            throw new Exception('No user ID provided');
        }
        
        global $wpdb;
        
        $result = $wpdb->insert(
            $wpdb->prefix . 'car_drive_user_notifications',
            array(
                'user_id' => $recipient['user_id'],
                'type' => $notification['type'],
                'title' => $notification['title'],
                'message' => $this->get_push_template($notification['type'], $notification['data']),
                'data' => json_encode($notification['data']),
                'is_read' => 0,
                'created_at' => current_time('mysql')
            )
        );
        
        if (!$result) {
            throw new Exception('Failed to store push notification');
        }
        
        return true;
    }
    
    /**
     * Get email template
     */
    private function get_email_template($type, $data)
    {
        $template_file = CAR_DRIVE_PLUGIN_PATH . "templates/emails/{$type}.php";
        
        if (file_exists($template_file)) {
            ob_start();
            extract($data);
            include $template_file;
            return ob_get_clean();
        }
        
        // Fallback to default template
        return $this->get_default_email_template($type, $data);
    }
    
    /**
     * Get default email template
     */
    private function get_default_email_template($type, $data)
    {
        $company_name = CarDriveConfig::get('general.company_name');
        $type_config = self::$notification_types[$type];
        
        $message = '<html><body>';
        $message .= '<div style="max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif;">';
        $message .= '<div style="background: #007cba; color: white; padding: 20px; text-align: center;">';
        $message .= '<h1 style="margin: 0;">' . esc_html($company_name) . '</h1>';
        $message .= '</div>';
        $message .= '<div style="padding: 20px; background: #f9f9f9;">';
        $message .= '<h2 style="color: #333;">' . esc_html($type_config['title']) . '</h2>';
        $message .= '<p>' . esc_html($type_config['description']) . '</p>';
        
        // Add dynamic content based on data
        if (!empty($data)) {
            $message .= '<div style="background: white; padding: 15px; border-radius: 5px; margin: 15px 0;">';
            $message .= '<h3>Detalhes:</h3>';
            $message .= '<ul>';
            foreach ($data as $key => $value) {
                if (is_string($value) || is_numeric($value)) {
                    $message .= '<li><strong>' . esc_html(ucfirst(str_replace('_', ' ', $key))) . ':</strong> ' . esc_html($value) . '</li>';
                }
            }
            $message .= '</ul>';
            $message .= '</div>';
        }
        
        $message .= '<div style="text-align: center; margin: 20px 0;">';
        $message .= '<a href="' . home_url('/car-drive/dashboard') . '" style="background: #007cba; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">Acessar Sistema</a>';
        $message .= '</div>';
        
        $message .= '</div>';
        $message .= '<div style="background: #333; color: white; padding: 15px; text-align: center; font-size: 12px;">';
        $message .= '<p>Esta é uma mensagem automática do sistema ' . esc_html($company_name) . '.</p>';
        $message .= '<p>Se você não deseja mais receber estas notificações, <a href="#" style="color: #ccc;">clique aqui</a>.</p>';
        $message .= '</div>';
        $message .= '</div>';
        $message .= '</body></html>';
        
        return $message;
    }
    
    /**
     * Get SMS template
     */
    private function get_sms_template($type, $data)
    {
        $company_name = CarDriveConfig::get('general.company_name');
        $type_config = self::$notification_types[$type];
        
        $message = $company_name . ': ' . $type_config['title'];
        
        // Add specific data for some types
        switch ($type) {
            case 'route_started':
                if (isset($data['route_origin'])) {
                    $message .= ' - Origem: ' . $data['route_origin'];
                }
                break;
            case 'route_completed':
                if (isset($data['route_destination'])) {
                    $message .= ' - Destino: ' . $data['route_destination'];
                }
                break;
        }
        
        return $message;
    }
    
    /**
     * Get push notification template
     */
    private function get_push_template($type, $data)
    {
        $type_config = self::$notification_types[$type];
        
        $message = $type_config['description'];
        
        // Customize based on data
        if (!empty($data['summary'])) {
            $message = $data['summary'];
        }
        
        return $message;
    }
    
    /**
     * Queue notification for later processing
     */
    private function queue_notification($notification)
    {
        global $wpdb;
        
        $result = $wpdb->insert(
            $wpdb->prefix . 'car_drive_notification_queue',
            array(
                'notification_id' => $notification['id'],
                'type' => $notification['type'],
                'recipients' => json_encode($notification['recipients']),
                'data' => json_encode($notification['data']),
                'priority' => $notification['priority'],
                'status' => 'queued',
                'created_at' => current_time('mysql'),
                'scheduled_at' => current_time('mysql')
            )
        );
        
        if ($result) {
            CarDriveErrorHandler::debug("Notification queued", array(
                'id' => $notification['id'],
                'type' => $notification['type']
            ));
            return true;
        }
        
        return false;
    }
    
    /**
     * Process notification queue
     */
    public function process_notification_queue()
    {
        global $wpdb;
        
        // Get pending notifications
        $notifications = $wpdb->get_results(
            "SELECT * FROM {$wpdb->prefix}car_drive_notification_queue 
             WHERE status = 'queued' 
             AND scheduled_at <= NOW() 
             ORDER BY priority DESC, created_at ASC 
             LIMIT 50"
        );
        
        if (empty($notifications)) {
            return;
        }
        
        CarDriveErrorHandler::info("Processing notification queue", array(
            'count' => count($notifications)
        ));
        
        foreach ($notifications as $queued_notification) {
            try {
                // Mark as processing
                $wpdb->update(
                    $wpdb->prefix . 'car_drive_notification_queue',
                    array('status' => 'processing'),
                    array('id' => $queued_notification->id)
                );
                
                // Reconstruct notification object
                $notification = array(
                    'id' => $queued_notification->notification_id,
                    'type' => $queued_notification->type,
                    'title' => self::$notification_types[$queued_notification->type]['title'],
                    'recipients' => json_decode($queued_notification->recipients, true),
                    'data' => json_decode($queued_notification->data, true),
                    'priority' => $queued_notification->priority,
                    'created_at' => $queued_notification->created_at
                );
                
                // Process notification
                $result = $this->process_notification($notification);
                
                // Update queue status
                $wpdb->update(
                    $wpdb->prefix . 'car_drive_notification_queue',
                    array(
                        'status' => $result['success'] ? 'sent' : 'failed',
                        'sent_at' => current_time('mysql'),
                        'error_message' => $result['success'] ? null : implode(', ', $result['errors'])
                    ),
                    array('id' => $queued_notification->id)
                );
                
            } catch (Exception $e) {
                CarDriveErrorHandler::error("Failed to process queued notification", array(
                    'queue_id' => $queued_notification->id,
                    'error' => $e->getMessage()
                ));
                
                // Mark as failed
                $wpdb->update(
                    $wpdb->prefix . 'car_drive_notification_queue',
                    array(
                        'status' => 'failed',
                        'error_message' => $e->getMessage()
                    ),
                    array('id' => $queued_notification->id)
                );
            }
        }
        
        // Cleanup old queue entries
        $wpdb->query(
            "DELETE FROM {$wpdb->prefix}car_drive_notification_queue 
             WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)"
        );
    }
    
    /**
     * Store notification in database
     */
    private function store_notification($notification, $sent_channels, $errors)
    {
        global $wpdb;
        
        $wpdb->insert(
            $wpdb->prefix . 'car_drive_notifications',
            array(
                'notification_id' => $notification['id'],
                'type' => $notification['type'],
                'title' => $notification['title'],
                'recipients' => json_encode($notification['recipients']),
                'data' => json_encode($notification['data']),
                'channels' => json_encode($sent_channels),
                'errors' => json_encode($errors),
                'status' => !empty($sent_channels) ? 'sent' : 'failed',
                'created_at' => current_time('mysql')
            )
        );
    }
    
    /**
     * Event handlers
     */
    public function on_booking_created($booking_id, $booking_data)
    {
        $recipients = array();
        
        // Notify admin
        $recipients[] = array(
            'email' => CarDriveConfig::get('general.company_email'),
            'user_id' => 1
        );
        
        // Notify customer if email provided
        if (!empty($booking_data['customer_email'])) {
            $recipients[] = array(
                'email' => $booking_data['customer_email']
            );
        }
        
        $this->send('booking_created', $recipients, array(
            'booking_id' => $booking_id,
            'customer_name' => $booking_data['customer_name'] ?? '',
            'route' => $booking_data['origin'] . ' → ' . $booking_data['destination'],
            'date' => $booking_data['date'] ?? '',
            'summary' => 'Nova reserva #' . $booking_id . ' criada'
        ));
    }
    
    public function on_route_started($route_id, $route_data)
    {
        $recipients = array();
        
        // Notify passengers
        if (!empty($route_data['passengers'])) {
            foreach ($route_data['passengers'] as $passenger) {
                if (!empty($passenger['phone'])) {
                    $recipients[] = array(
                        'phone' => $passenger['phone'],
                        'email' => $passenger['email'] ?? ''
                    );
                }
            }
        }
        
        $this->send('route_started', $recipients, array(
            'route_id' => $route_id,
            'driver_name' => $route_data['driver_name'] ?? '',
            'vehicle_plate' => $route_data['vehicle_plate'] ?? '',
            'route_origin' => $route_data['origin'] ?? '',
            'estimated_arrival' => $route_data['estimated_arrival'] ?? '',
            'summary' => 'Sua viagem foi iniciada'
        ), 'high');
    }
    
    public function on_system_error($error_level, $error_data)
    {
        if ($error_level === 'critical') {
            $recipients = array(
                array(
                    'email' => CarDriveConfig::get('general.company_email'),
                    'user_id' => 1
                )
            );
            
            $this->send('system_error', $recipients, array(
                'error_message' => $error_data['message'] ?? 'Erro não especificado',
                'error_file' => $error_data['file'] ?? '',
                'error_line' => $error_data['line'] ?? '',
                'timestamp' => current_time('mysql'),
                'summary' => 'Erro crítico detectado no sistema'
            ), 'high');
        }
    }
    
    /**
     * Check maintenance alerts
     */
    public function check_maintenance_alerts()
    {
        global $wpdb;
        
        // Get vehicles with upcoming maintenance
        $vehicles = $wpdb->get_results(
            "SELECT v.*, e.nome_fantasia as empresa_nome 
             FROM {$wpdb->prefix}car_drive_veiculos v
             LEFT JOIN {$wpdb->prefix}car_drive_empresas e ON v.empresa_id = e.id
             WHERE v.proxima_manutencao <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
             AND v.status = 'ativo'"
        );
        
        foreach ($vehicles as $vehicle) {
            $recipients = array(
                array(
                    'email' => CarDriveConfig::get('general.company_email'),
                    'user_id' => 1
                )
            );
            
            $days_until = $wpdb->get_var($wpdb->prepare(
                "SELECT DATEDIFF(proxima_manutencao, CURDATE()) FROM {$wpdb->prefix}car_drive_veiculos WHERE id = %d",
                $vehicle->id
            ));
            
            $this->send('maintenance_due', $recipients, array(
                'vehicle_plate' => $vehicle->placa,
                'vehicle_model' => $vehicle->marca . ' ' . $vehicle->modelo,
                'empresa_nome' => $vehicle->empresa_nome,
                'days_until' => max(0, $days_until),
                'maintenance_date' => $vehicle->proxima_manutencao,
                'summary' => "Manutenção do veículo {$vehicle->placa} vence em {$days_until} dias"
            ));
        }
    }
    
    /**
     * Check document expiry
     */
    public function check_document_expiry()
    {
        global $wpdb;
        
        // Get drivers with expiring CNH
        $drivers = $wpdb->get_results(
            "SELECT m.*, e.nome_fantasia as empresa_nome 
             FROM {$wpdb->prefix}car_drive_motoristas m
             LEFT JOIN {$wpdb->prefix}car_drive_empresas e ON m.empresa_id = e.id
             WHERE m.cnh_vencimento <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
             AND m.ativo = 1"
        );
        
        foreach ($drivers as $driver) {
            $recipients = array(
                array(
                    'email' => CarDriveConfig::get('general.company_email'),
                    'user_id' => 1
                )
            );
            
            if (!empty($driver->email)) {
                $recipients[] = array(
                    'email' => $driver->email
                );
            }
            
            $days_until = $wpdb->get_var($wpdb->prepare(
                "SELECT DATEDIFF(cnh_vencimento, CURDATE()) FROM {$wpdb->prefix}car_drive_motoristas WHERE id = %d",
                $driver->id
            ));
            
            $this->send('document_expiring', $recipients, array(
                'driver_name' => $driver->nome,
                'document_type' => 'CNH',
                'cnh_number' => $driver->cnh,
                'expiry_date' => $driver->cnh_vencimento,
                'days_until' => max(0, $days_until),
                'empresa_nome' => $driver->empresa_nome,
                'summary' => "CNH do motorista {$driver->nome} vence em {$days_until} dias"
            ));
        }
    }
    
    /**
     * AJAX Handlers
     */
    public function ajax_get_notifications()
    {
        check_ajax_referer('car_drive_nonce', 'nonce');
        
        if (!current_user_can('car_drive_limited_access')) {
            wp_send_json_error('Permissão negada');
        }
        
        $user_id = get_current_user_id();
        $limit = intval($_POST['limit'] ?? 10);
        $offset = intval($_POST['offset'] ?? 0);
        
        global $wpdb;
        
        $notifications = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}car_drive_user_notifications 
             WHERE user_id = %d 
             ORDER BY created_at DESC 
             LIMIT %d OFFSET %d",
            $user_id,
            $limit,
            $offset
        ));
        
        $unread_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}car_drive_user_notifications 
             WHERE user_id = %d AND is_read = 0",
            $user_id
        ));
        
        wp_send_json_success(array(
            'notifications' => $notifications,
            'unread_count' => intval($unread_count)
        ));
    }
    
    public function ajax_mark_notification_read()
    {
        check_ajax_referer('car_drive_nonce', 'nonce');
        
        if (!current_user_can('car_drive_limited_access')) {
            wp_send_json_error('Permissão negada');
        }
        
        $notification_id = intval($_POST['notification_id'] ?? 0);
        $user_id = get_current_user_id();
        
        global $wpdb;
        
        $result = $wpdb->update(
            $wpdb->prefix . 'car_drive_user_notifications',
            array('is_read' => 1, 'read_at' => current_time('mysql')),
            array('id' => $notification_id, 'user_id' => $user_id)
        );
        
        if ($result !== false) {
            wp_send_json_success('Notificação marcada como lida');
        } else {
            wp_send_json_error('Erro ao marcar notificação');
        }
    }
    
    /**
     * Utility functions
     */
    private function normalize_recipients($recipients)
    {
        $normalized = array();
        
        foreach ($recipients as $recipient) {
            if (is_string($recipient)) {
                // Assume it's an email
                $normalized[] = array('email' => $recipient);
            } elseif (is_array($recipient)) {
                $normalized[] = $recipient;
            }
        }
        
        return $normalized;
    }
    
    private function get_recipient_channels($recipient, $type_config)
    {
        $channels = array();
        
        // Email channel
        if (!empty($recipient['email']) && $type_config['supports_email']) {
            $channels[] = 'email';
        }
        
        // SMS channel
        if (!empty($recipient['phone']) && $type_config['supports_sms']) {
            $channels[] = 'sms';
        }
        
        // Push channel
        if (!empty($recipient['user_id']) && $type_config['supports_push']) {
            $channels[] = 'push';
        }
        
        return $channels;
    }
    
    private function is_notification_enabled($type)
    {
        $settings = CarDriveConfig::get('email.notification_types', array());
        return $settings[$type] ?? self::$notification_types[$type]['default_enabled'];
    }
    
    private function parse_template($template, $data)
    {
        foreach ($data as $key => $value) {
            if (is_string($value) || is_numeric($value)) {
                $template = str_replace("{{$key}}", $value, $template);
            }
        }
        
        return $template;
    }
    
    /**
     * Get notification statistics
     */
    public function get_statistics($days = 30)
    {
        global $wpdb;
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT 
                COUNT(*) as total_sent,
                SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as successful,
                SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed,
                COUNT(DISTINCT type) as unique_types
             FROM {$wpdb->prefix}car_drive_notifications 
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)",
            $days
        ), ARRAY_A);
    }
}

// Initialize notification system
add_action('plugins_loaded', function() {
    CarDriveNotifications::getInstance();
});
