<?php
declare(strict_types=1);

namespace SlimMvcTools;

/**
 * Contains key names for your application's settings
 *
 * @author rotimi
 */
class AppSettingsKeys {
    
    public const string DISPLAY_ERROR_DETAILS = 'displayErrorDetails';
    
    public const string LOG_ERRORS = 'logErrors';
    
    public const string LOG_ERROR_DETAILS = 'logErrorDetails';
    
    public const string ADD_CONTENT_LENGTH_HEADER = 'addContentLengthHeader';
    
    public const string APP_BASE_PATH = 'app_base_path';
    
    public const string ERROR_TEMPLATE_FILE_PATH = 'error_template_file';
    
    public const string USE_MVC_ROUTES = 'use_mvc_routes';
    
    public const string MVC_ROUTES_HTTP_METHODS = 'mvc_routes_http_methods';
    
    public const string AUTO_PREPEND_ACTION_TO_ACTION_METHOD_NAMES = 'auto_prepend_action_to_action_method_names';
    
    public const string DEFAULT_CONTROLLER_CLASS_NAME = 'default_controller_class_name';
    
    public const string DEFAULT_ACTION_NAME = 'default_action_name';
    
    public const string ERROR_HANDLER_CLASS = 'error_handler_class';
    
    public const string HTML_RENDERER_CLASS = 'html_renderer_class';
    
    public const string JSON_RENDERER_CLASS = 'json_renderer_class';
    
    public const string LOG_RENDERER_CLASS = 'log_renderer_class';
    
    public const string XML_RENDERER_CLASS = 'xml_renderer_class';
    
    public const string SESSION_START_OPTIONS = 'session_start_options';
}
