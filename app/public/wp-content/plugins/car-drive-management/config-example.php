<?php
/**
 * Car Drive Management System - Configuration Example
 * Copy this content to your wp-config.php file to customize the plugin behavior
 * 
 * IMPORTANT: Add these configurations BEFORE the line:
 * /* That's all, stop editing! Happy publishing. */
 */

// ==============================================
// CAR DRIVE - BASIC CONFIGURATION
// ==============================================

// Plugin version (automatically set, don't change)
// define('CAR_DRIVE_VERSION', '2.0.0');

// Enable/disable debug mode (recommended: false in production)
define('CAR_DRIVE_DEBUG', false);

// Security level: 'low', 'medium', 'high'
define('CAR_DRIVE_SECURITY_LEVEL', 'high');

// ==============================================
// CAR DRIVE - DATABASE CONFIGURATION
// ==============================================

// Custom table prefix (optional - uses WordPress prefix by default)
// define('CAR_DRIVE_TABLE_PREFIX', 'cd_');

// Database connection timeout in seconds
define('CAR_DRIVE_DB_TIMEOUT', 30);

// Enable database query logging (recommended: false in production)
define('CAR_DRIVE_LOG_QUERIES', false);

// ==============================================
// CAR DRIVE - CACHE CONFIGURATION
// ==============================================

// Enable caching system
define('CAR_DRIVE_CACHE_ENABLED', true);

// Default cache duration in seconds (1 hour)
define('CAR_DRIVE_CACHE_DURATION', 3600);

// Cache driver: 'transient', 'redis', 'memcached'
define('CAR_DRIVE_CACHE_DRIVER', 'transient');

// Redis configuration (if using Redis)
define('CAR_DRIVE_REDIS_HOST', '127.0.0.1');
define('CAR_DRIVE_REDIS_PORT', 6379);
define('CAR_DRIVE_REDIS_PASSWORD', '');
define('CAR_DRIVE_REDIS_DATABASE', 0);

// Memcached configuration (if using Memcached)
define('CAR_DRIVE_MEMCACHED_HOST', '127.0.0.1');
define('CAR_DRIVE_MEMCACHED_PORT', 11211);

// ==============================================
// CAR DRIVE - SECURITY CONFIGURATION
// ==============================================

// Force SSL/HTTPS for all Car Drive pages
define('CAR_DRIVE_FORCE_SSL', true);

// Session timeout in seconds (1 hour)
define('CAR_DRIVE_SESSION_TIMEOUT', 3600);

// Maximum login attempts before lockout
define('CAR_DRIVE_MAX_LOGIN_ATTEMPTS', 5);

// Lockout duration in seconds (15 minutes)
define('CAR_DRIVE_LOCKOUT_TIME', 900);

// Enable two-factor authentication
define('CAR_DRIVE_ENABLE_2FA', false);

// Password minimum length
define('CAR_DRIVE_MIN_PASSWORD_LENGTH', 8);

// Require strong passwords
define('CAR_DRIVE_REQUIRE_STRONG_PASSWORDS', true);

// Enable brute force protection
define('CAR_DRIVE_BRUTE_FORCE_PROTECTION', true);

// ==============================================
// CAR DRIVE - FILE UPLOAD CONFIGURATION
// ==============================================

// Maximum file upload size in bytes (10MB)
define('CAR_DRIVE_MAX_FILE_SIZE', 10485760);

// Allowed file types for upload
define('CAR_DRIVE_ALLOWED_FILE_TYPES', 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx');

// Upload directory (relative to wp-content/uploads/)
define('CAR_DRIVE_UPLOAD_DIR', 'car-drive');

// Enable file virus scanning (requires ClamAV)
define('CAR_DRIVE_VIRUS_SCAN', false);

// ==============================================
// CAR DRIVE - EMAIL CONFIGURATION
// ==============================================

// SMTP Configuration (optional - uses WordPress mail by default)
define('CAR_DRIVE_SMTP_HOST', '');
define('CAR_DRIVE_SMTP_PORT', 587);
define('CAR_DRIVE_SMTP_USERNAME', '');
define('CAR_DRIVE_SMTP_PASSWORD', '');
define('CAR_DRIVE_SMTP_SECURE', 'tls'); // 'tls', 'ssl', or ''

// Default "from" email for notifications
define('CAR_DRIVE_FROM_EMAIL', get_option('admin_email'));

// Default "from" name for notifications
define('CAR_DRIVE_FROM_NAME', get_bloginfo('name'));

// Enable email notifications
define('CAR_DRIVE_EMAIL_NOTIFICATIONS', true);

// ==============================================
// CAR DRIVE - MAPS CONFIGURATION
// ==============================================

// Maps provider: 'google', 'openstreetmap', 'mapbox'
define('CAR_DRIVE_MAPS_PROVIDER', 'google');

// Google Maps API Key (required for Google Maps)
define('CAR_DRIVE_GOOGLE_MAPS_API_KEY', '');

// MapBox Access Token (required for MapBox)
define('CAR_DRIVE_MAPBOX_TOKEN', '');

// Default map center (São Paulo coordinates)
define('CAR_DRIVE_DEFAULT_LAT', -23.5505);
define('CAR_DRIVE_DEFAULT_LNG', -46.6333);

// Default map zoom level
define('CAR_DRIVE_DEFAULT_ZOOM', 12);

// Enable real-time tracking
define('CAR_DRIVE_REALTIME_TRACKING', false);

// Tracking update interval in seconds
define('CAR_DRIVE_TRACKING_INTERVAL', 30);

// ==============================================
// CAR DRIVE - BACKUP CONFIGURATION
// ==============================================

// Enable automatic backups
define('CAR_DRIVE_AUTO_BACKUP', true);

// Backup frequency: 'daily', 'weekly', 'monthly'
define('CAR_DRIVE_BACKUP_FREQUENCY', 'daily');

// Maximum number of backups to keep
define('CAR_DRIVE_MAX_BACKUPS', 10);

// Backup compression (requires gzip)
define('CAR_DRIVE_BACKUP_COMPRESSION', true);

// Include logs in backup
define('CAR_DRIVE_BACKUP_INCLUDE_LOGS', false);

// Backup notification email
define('CAR_DRIVE_BACKUP_NOTIFICATION_EMAIL', get_option('admin_email'));

// Remote backup storage (optional)
define('CAR_DRIVE_REMOTE_BACKUP', false);
define('CAR_DRIVE_REMOTE_BACKUP_TYPE', 's3'); // 's3', 'ftp', 'dropbox'

// AWS S3 Configuration (if using S3 for backups)
define('CAR_DRIVE_AWS_ACCESS_KEY', '');
define('CAR_DRIVE_AWS_SECRET_KEY', '');
define('CAR_DRIVE_AWS_BUCKET', '');
define('CAR_DRIVE_AWS_REGION', 'us-east-1');

// ==============================================
// CAR DRIVE - PERFORMANCE CONFIGURATION
// ==============================================

// Enable asset minification
define('CAR_DRIVE_MINIFY_ASSETS', true);

// Enable GZIP compression for assets
define('CAR_DRIVE_GZIP_ASSETS', true);

// Enable lazy loading for images
define('CAR_DRIVE_LAZY_LOAD', true);

// Maximum database query execution time (seconds)
define('CAR_DRIVE_MAX_QUERY_TIME', 5);

// Enable query optimization
define('CAR_DRIVE_OPTIMIZE_QUERIES', true);

// Maximum concurrent AJAX requests
define('CAR_DRIVE_MAX_CONCURRENT_REQUESTS', 5);

// ==============================================
// CAR DRIVE - LOGGING CONFIGURATION
// ==============================================

// Log level: 'emergency', 'alert', 'critical', 'error', 'warning', 'notice', 'info', 'debug'
define('CAR_DRIVE_LOG_LEVEL', 'warning');

// Maximum log file size in bytes (10MB)
define('CAR_DRIVE_MAX_LOG_SIZE', 10485760);

// Maximum number of log files to keep
define('CAR_DRIVE_MAX_LOG_FILES', 5);

// Log cleanup frequency in days
define('CAR_DRIVE_LOG_CLEANUP_DAYS', 30);

// Enable error reporting to external service
define('CAR_DRIVE_EXTERNAL_ERROR_REPORTING', false);

// External error reporting service URL
define('CAR_DRIVE_ERROR_REPORTING_URL', '');

// ==============================================
// CAR DRIVE - API CONFIGURATION
// ==============================================

// Enable REST API
define('CAR_DRIVE_ENABLE_API', false);

// API rate limiting (requests per hour)
define('CAR_DRIVE_API_RATE_LIMIT', 1000);

// API authentication method: 'key', 'jwt', 'oauth'
define('CAR_DRIVE_API_AUTH_METHOD', 'key');

// API key for external integrations
define('CAR_DRIVE_API_KEY', '');

// JWT secret key for API authentication
define('CAR_DRIVE_JWT_SECRET', '');

// ==============================================
// CAR DRIVE - INTEGRATION CONFIGURATION
// ==============================================

// WhatsApp Business API Configuration
define('CAR_DRIVE_WHATSAPP_ENABLED', false);
define('CAR_DRIVE_WHATSAPP_API_KEY', '');
define('CAR_DRIVE_WHATSAPP_PHONE_NUMBER', '');

// SMS Provider Configuration
define('CAR_DRIVE_SMS_ENABLED', false);
define('CAR_DRIVE_SMS_PROVIDER', 'twilio'); // 'twilio', 'nexmo', 'zenvia'
define('CAR_DRIVE_SMS_API_KEY', '');
define('CAR_DRIVE_SMS_API_SECRET', '');

// Payment Gateway Configuration
define('CAR_DRIVE_PAYMENT_ENABLED', false);
define('CAR_DRIVE_PAYMENT_PROVIDER', 'stripe'); // 'stripe', 'paypal', 'pagseguro'
define('CAR_DRIVE_PAYMENT_API_KEY', '');
define('CAR_DRIVE_PAYMENT_WEBHOOK_SECRET', '');

// ==============================================
// CAR DRIVE - ADVANCED CONFIGURATION
// ==============================================

// Enable maintenance mode
define('CAR_DRIVE_MAINTENANCE_MODE', false);

// Maintenance mode message
define('CAR_DRIVE_MAINTENANCE_MESSAGE', 'Sistema em manutenção. Voltamos em breve.');

// Enable developer mode (shows additional debug info)
define('CAR_DRIVE_DEVELOPER_MODE', false);

// Custom CSS file path (relative to plugin directory)
define('CAR_DRIVE_CUSTOM_CSS', 'assets/css/custom.css');

// Custom JavaScript file path (relative to plugin directory)
define('CAR_DRIVE_CUSTOM_JS', 'assets/js/custom.js');

// Enable telemetry (anonymous usage statistics)
define('CAR_DRIVE_TELEMETRY', true);

// Custom timezone (uses WordPress timezone by default)
define('CAR_DRIVE_TIMEZONE', '');

// ==============================================
// CAR DRIVE - MULTISITE CONFIGURATION
// ==============================================

// Enable multisite support
define('CAR_DRIVE_MULTISITE', false);

// Share data across sites in network
define('CAR_DRIVE_NETWORK_SHARED_DATA', false);

// Network admin capabilities
define('CAR_DRIVE_NETWORK_ADMIN', true);

// ==============================================
// EXAMPLE CONFIGURATIONS FOR DIFFERENT ENVIRONMENTS
// ==============================================

/*
// DEVELOPMENT ENVIRONMENT
define('CAR_DRIVE_DEBUG', true);
define('CAR_DRIVE_LOG_LEVEL', 'debug');
define('CAR_DRIVE_CACHE_ENABLED', false);
define('CAR_DRIVE_MINIFY_ASSETS', false);
define('CAR_DRIVE_DEVELOPER_MODE', true);

// STAGING ENVIRONMENT
define('CAR_DRIVE_DEBUG', true);
define('CAR_DRIVE_LOG_LEVEL', 'info');
define('CAR_DRIVE_CACHE_ENABLED', true);
define('CAR_DRIVE_MINIFY_ASSETS', true);
define('CAR_DRIVE_SECURITY_LEVEL', 'medium');

// PRODUCTION ENVIRONMENT
define('CAR_DRIVE_DEBUG', false);
define('CAR_DRIVE_LOG_LEVEL', 'warning');
define('CAR_DRIVE_CACHE_ENABLED', true);
define('CAR_DRIVE_MINIFY_ASSETS', true);
define('CAR_DRIVE_SECURITY_LEVEL', 'high');
define('CAR_DRIVE_FORCE_SSL', true);
*/

// ==============================================
// CAR DRIVE - CUSTOM HOOKS AND FILTERS
// ==============================================

/*
// Example custom configurations using hooks and filters

// Customize cache duration based on data type
add_filter('car_drive_cache_duration', function($duration, $cache_key) {
    if (strpos($cache_key, 'dashboard') !== false) {
        return 300; // 5 minutes for dashboard data
    }
    if (strpos($cache_key, 'reports') !== false) {
        return 1800; // 30 minutes for reports
    }
    return $duration;
}, 10, 2);

// Customize email templates
add_filter('car_drive_email_template', function($template, $type) {
    if ($type === 'route_notification') {
        return get_template_directory() . '/car-drive/emails/route-notification.php';
    }
    return $template;
}, 10, 2);

// Add custom validation rules
add_filter('car_drive_validation_rules', function($rules) {
    $rules['custom_field'] = ['required', 'min:3', 'max:50'];
    return $rules;
});

// Customize user permissions
add_filter('car_drive_user_permissions', function($permissions, $user_id) {
    $user = get_user_by('id', $user_id);
    if ($user && in_array('super_admin', $user->roles)) {
        $permissions[] = 'car_drive_super_access';
    }
    return $permissions;
}, 10, 2);
*/

/**
 * CONFIGURATION NOTES:
 * 
 * 1. Always backup your wp-config.php file before making changes
 * 2. Test configurations in a staging environment first
 * 3. Some configurations require additional PHP extensions or services
 * 4. Consult the documentation for detailed explanations of each option
 * 5. Contact support if you need help with advanced configurations
 * 
 * SECURITY CONSIDERATIONS:
 * 
 * - Never commit API keys or passwords to version control
 * - Use environment variables for sensitive data when possible
 * - Regularly rotate API keys and passwords
 * - Monitor logs for suspicious activity
 * - Keep the plugin updated to the latest version
 * 
 * PERFORMANCE TIPS:
 * 
 * - Enable caching in production environments
 * - Use a CDN for static assets
 * - Optimize your database regularly
 * - Monitor memory usage and query performance
 * - Use object caching (Redis/Memcached) for high-traffic sites
 */
