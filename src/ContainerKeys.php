<?php
declare(strict_types=1);

namespace SlimMvcTools;

/**
 * A class with only constant definitions of keys for items put in the instance
 * of \SlimMvcTools\Container that gets injected into 
 * \SlimMvcTools\Controllers\BaseController or any of its sub-classes
 * 
 * @author rotimi
 */
class ContainerKeys {

    public const string NEW_RESPONSE_OBJECT = \Psr\Http\Message\ResponseInterface::class;
    
    public const string NEW_REQUEST_OBJECT = \Psr\Http\Message\ServerRequestInterface::class;
    
    public const string LAYOUT_RENDERER = 'new_layout_renderer';
    
    public const string VIEW_RENDERER = 'new_view_renderer';
    
    public const string LOGGER = 'logger';
    
    public const string VESPULA_AUTH = 'vespula_auth';
    
    public const string APP_SETTINGS = 'settings';
    
    public const string NAMESPACES_4_CONTROLLERS = 'namespaces_for_controllers';
    
    public const string LOCALE_OBJ = 'vespula_locale_obj';
    
    public const string VALID_LOCALES = 'valid_locales';
    
    public const string DEFAULT_LOCALE = 'default_locale';
}
