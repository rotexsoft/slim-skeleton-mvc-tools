<?php
declare(strict_types=1);

namespace SlimMvcTools\Controllers;

use \Psr\Http\Message\ServerRequestInterface;
use \Psr\Http\Message\ResponseInterface;
use \SlimMvcTools\AppSettingsKeys;
use \SlimMvcTools\ContainerKeys;
use \SlimMvcTools\Utils;

/**
 * A base controller class that should be extended to build mvc controllers
 * in https://github.com/rotexsoft/slim-skeleton-mvc-app applications. 
 * There is a command-line tool for building such controllers.
 *
 * @author Rotimi Adegbamigbe
 */
class BaseController
{
    public const string RESPONSE_CONTENT_TYPE_HEADER_KEY = 'Content-Type';
    
    public const string RESPONSE_CONTENT_TYPE_JSON = 'application/json';
    
    public const string RESPONSE_CONTENT_TYPE_CSV = 'text/csv; charset=UTF-8';
    
    public const string RESPONSE_CONTENT_TYPE_HTML = 'text/html; charset=UTF-8';
    
    /**
     * View object for rendering layout files
     * @psalm-suppress PossiblyUnusedProperty
     */
    protected \Rotexsoft\FileRenderer\Renderer $layout_renderer;

    /**
     * View object for rendering view files associated with controller actions
     * @psalm-suppress PossiblyUnusedProperty
     */
    protected \Rotexsoft\FileRenderer\Renderer $view_renderer;
    
    /**
     * An auth object used by the following methods of this class:
     *  - isLoggedIn
     *  - actionLogin
     *      - doLogin
     *  - actionLogout
     *  - actionLoginStatus
     * @psalm-suppress PossiblyUnusedProperty
     */
    protected \Vespula\Auth\Auth $vespula_auth;
    
    /**
     * Object for getting locale specific translations of text to be displayed
     */
    protected \Vespula\Locale\Locale $vespula_locale;
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getVespulaLocale(): \Vespula\Locale\Locale {
        
        return $this->vespula_locale;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function setVespulaLocale(\Vespula\Locale\Locale $nu_locale): static {
        
        $this->vespula_locale = $nu_locale;
        
        return $this;
    }
    
    /**
     * Object for logging events
     * @psalm-suppress PossiblyUnusedProperty
     */
    protected \Psr\Log\LoggerInterface $logger;
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getLogger(): \Psr\Log\LoggerInterface {
        
        return $this->logger;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function setLogger(\Psr\Log\LoggerInterface $nu_logger): static {
        
        $this->logger = $nu_logger;
        
        return $this;
    }
    
    /**
     * Will be used in actionLogin() to construct the url to redirect to upon successful login,
     * if $_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT] is not set
     * @psalm-suppress PossiblyUnusedProperty
     */
    protected string $login_success_redirect_action = 'index';
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getLoginSuccessRedirectAction(): string {
        
        return $this->login_success_redirect_action;
    }
    
    /**
     * Will be used in actionLogin() to construct the url to redirect to upon successful login,
     * if $_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT] is not set
     * @psalm-suppress PossiblyUnusedProperty
     */
    protected string $login_success_redirect_controller = 'base-controller';
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getLoginSuccessRedirectController(): string {
        
        return $this->login_success_redirect_controller;
    }

    /**
     * The action section of the url.
     *
     * It should be set to an empty string if the action was not specified via the url
     *
     * Eg. http://localhost/slim-skeleton-mvc-app/public/base-controller/action-index
     * will result in $this->action_name_from_uri === 'action-index'
     *
     * http://localhost/slim-skeleton-mvc-app/public/base-controller/
     * will result in $this->action_name_from_uri === ''
     */
    protected string $action_name_from_uri = '';
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getActionNameFromUri(): string {
        
        return $this->action_name_from_uri;
    }

    /**
     * The controller section of the url.
     *
     * It should be set to an empty string if the controller was not specified via the url
     *
     * Eg. http://localhost/slim-skeleton-mvc-app/public/base-controller/action-index
     * will result in $this->controller_name_from_uri === 'base-controller'
     *
     * http://localhost/slim-skeleton-mvc-app/public/
     * will result in $this->controller_name_from_uri === ''
     */
    protected string $controller_name_from_uri = '';
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getControllerNameFromUri(): string {
        
        return $this->controller_name_from_uri;
    }
    
    /**
     * The name of the layout file that will be rendered by $this->layout_renderer inside
     * $this->renderLayout(..)
     * @psalm-suppress PossiblyUnusedProperty
     */
    protected string $layout_template_file_name = 'main-template.php';
    
    /**
     * The name of the view file containing the login form that will be
     * rendered when actionLogin is called
     * @psalm-suppress PossiblyUnusedProperty
     */
    protected string $login_view_file_name = 'login.php';
    
    //////////////////////////////////
    // Constants
    //////////////////////////////////
    
    /**
     * Name of the query string parameter whose value specified the selected
     * language that will be used by the locale object to translate strings
     * in your application.
     */
    public const string GET_QUERY_PARAM_SELECTED_LANG = 'selected_lang';
    
    //////////////////////////////////
    // Session Parameter keys
    //////////////////////////////////
    
    /**
     * Key name in $_SESSION whose corresponding value is a path to redirect to
     * after a successful login in your application.
     */
    public const string SESSN_PARAM_LOGIN_REDIRECT = self::class . '_login_redirect_path';
    
    /**
     * Key name in $_SESSION whose corresponding value is the currently selected
     * language that will be used by the locale object to translate strings
     * in your application.
     */
    public const string SESSN_PARAM_CURRENT_LOCALE_LANG = self::class . '_current_locale_language';
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function __construct(
        /**
         * A container object containing dependencies needed by the controller.
         */
        protected \Psr\Container\ContainerInterface $container, 
        string $controller_name_from_uri,
        string $action_name_from_uri,
        /**
         * Request Object
         */
        protected \Psr\Http\Message\ServerRequestInterface $request, 
        /**
         * Response Object
         * @psalm-suppress PossiblyUnusedProperty
         */
        protected \Psr\Http\Message\ResponseInterface $response
    ) {
        $this->action_name_from_uri = ($action_name_from_uri !== '') ? $action_name_from_uri : $this->action_name_from_uri;
        $this->controller_name_from_uri = ($controller_name_from_uri !== '') ? $controller_name_from_uri : $this->controller_name_from_uri;
        
        /** @psalm-suppress MixedAssignment */
        $this->logger = $this->getContainerItem(ContainerKeys::LOGGER);
        
        /** @psalm-suppress MixedAssignment */
        $this->vespula_locale = $this->getContainerItem(ContainerKeys::LOCALE_OBJ);
        
        /** @psalm-suppress MixedAssignment */
        $this->vespula_auth = $this->getContainerItem(ContainerKeys::VESPULA_AUTH);
        $this->updateSelectedLanguage();
        
        /**
         * @psalm-suppress MixedAssignment
         */
        $this->layout_renderer = $this->getContainerItem(ContainerKeys::LAYOUT_RENDERER);
        
        /**
         * @psalm-suppress MixedAssignment
         */
        $this->view_renderer = $this->getContainerItem(ContainerKeys::VIEW_RENDERER);
        
        $uri_path = $this->request->getUri()->getPath();
        
        if( 
            ( ($this->controller_name_from_uri === '') || ($this->action_name_from_uri === '') )
            && ( ($uri_path !== '') && ($uri_path !== '/') && (str_contains($uri_path, '/')) )
        ) {
            // Calculate $this->controller_name_from_uri and / or
            // $this->action_name_from_uri if necessary
            if( $uri_path[0] === '/' ) {

                // Remove leading slash /
                $uri_path = substr($uri_path, 1);
            }

            $uri_path_parts = explode('/', $uri_path);

            if( ($this->controller_name_from_uri === '') ) {

                $this->controller_name_from_uri = $uri_path_parts[0];
            }

            if( count($uri_path_parts) >= 2 && ($this->action_name_from_uri === '') ) {

                $this->action_name_from_uri = $uri_path_parts[1];
            }
        }
    }

    /**
     * A helper method to start a new session using session settings specified
     * in your app's settings file. The settings key in the settings array for
     * for session_start settings is expected to be 
     * \SlimMvcTools\AppSettingsKeys::SESSION_START_OPTIONS
     */
    protected function startSession(): void {
        
        $session_start_settings = 
            $this->getAppSetting(AppSettingsKeys::SESSION_START_OPTIONS) !== null
                ? (array)$this->getAppSetting(AppSettingsKeys::SESSION_START_OPTIONS)
                : [];
        
        if(isset($session_start_settings['name'])) {
            
            session_name((string)$session_start_settings['name']);
        }

        session_start($session_start_settings);
    }
    
    /**
     * This method tries to store the currently selected language code (like en_US)
     * specified in a query string parameter whose name is the value contained in
     * in \SlimMvcTools\Controllers\BaseController::GET_QUERY_PARAM_SELECTED_LANG
     * in $_SESSION if the specified language code is one of the acceptable language
     * codes defined for your application's dependencies file and updates the locale
     * object to switch to that language.
     * 
     * If the query string parameter does not exist, it looks in $_SESSION to see
     * if any language code was previously stored there, if yes, it updates the
     * locale object to switch to that language.
     * 
     * If there wasn't any query string parameter or previously stored language
     * code in $_SESSION, this method does nothing. The locale object will use
     * the default language code defined in your application's dependencies file.
     * 
     * @psalm-suppress InvalidScalarArgument
     */
    public function updateSelectedLanguage() : void {

        $query_params = $this->request->getQueryParams();

        /**
         * @psalm-suppress MixedArgument
         */
        if( 
            array_key_exists(self::GET_QUERY_PARAM_SELECTED_LANG, $query_params)
            && in_array(
                $query_params[self::GET_QUERY_PARAM_SELECTED_LANG], 
                $this->getContainerItem(ContainerKeys::VALID_LOCALES),
                true
            )
        ) {
            // User specified a language in the uri which is an acceptable
            // language defined for this application
            /**
             * @psalm-suppress MixedArgument
             */
            $this->vespula_locale->setCode($query_params[self::GET_QUERY_PARAM_SELECTED_LANG]);

            if (session_status() !== \PHP_SESSION_ACTIVE) {

                $this->startSession();
            }

            // also store in session
            /**
             * @psalm-suppress MixedAssignment
             */
            $_SESSION[self::SESSN_PARAM_CURRENT_LOCALE_LANG] = 
                $query_params[self::GET_QUERY_PARAM_SELECTED_LANG];

        } elseif (
            session_status() === \PHP_SESSION_ACTIVE         
            && array_key_exists(self::SESSN_PARAM_CURRENT_LOCALE_LANG, $_SESSION)
        ) {
            $this->vespula_locale->setCode($_SESSION[self::SESSN_PARAM_CURRENT_LOCALE_LANG]);
        }
        // else { // default lang is already preconfigured in dependencies file }
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getVespulaAuthObject(): \Vespula\Auth\Auth {
        
        return $this->vespula_auth;
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function setVespulaAuthObject(\Vespula\Auth\Auth $vespula_auth): static {

        $this->vespula_auth = $vespula_auth;
        
        return $this;
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getLayoutRenderer(): \Rotexsoft\FileRenderer\Renderer {
        
        return $this->layout_renderer;
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function setLayoutRenderer(\Rotexsoft\FileRenderer\Renderer $renderer): static {

        $this->layout_renderer = $renderer;
        
        return $this;
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getViewRenderer(): \Rotexsoft\FileRenderer\Renderer {
        
        return $this->view_renderer;
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function setViewRenderer(\Rotexsoft\FileRenderer\Renderer $renderer): static {

        $this->view_renderer = $renderer;
        
        return $this;
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getRequest():\Psr\Http\Message\ServerRequestInterface {

        return $this->request;
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function setRequest(\Psr\Http\Message\ServerRequestInterface $request): static {

        $this->request = $request;
        
        return $this;
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getResponse(): \Psr\Http\Message\ResponseInterface {

        return $this->response;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function setResponse(\Psr\Http\Message\ResponseInterface $response): static {

        $this->response = $response;
        
        return $this;
    }
    
    /** 
     * Grab the application setting value with the \SlimMvcTools\AppSettingsKeys::APP_BASE_PATH key from the
     * application's settings array.
     * 
     * @psalm-suppress MixedInferredReturnType
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getAppBasePath(): string {
        
        /** 
         * @psalm-suppress MixedArrayAccess
         * @psalm-suppress MixedReturnStatement
         */
        return $this->getAppSetting(AppSettingsKeys::APP_BASE_PATH);
    }
    
    /**
     * Grab the application setting value with the specified key $setting_key
     * from the application's settings array and return the value if $setting_key
     * actually exists as a key in the application's settings array or return null
     * if not.
     * 
     * @param string $setting_key a key in the application's settings array whose
     *                            value is to be returned by this method
     */
    public function getAppSetting(string $setting_key): mixed {
 
       /** 
         * @psalm-suppress MixedAssignment
         */
        $settings = $this->getContainerItem(ContainerKeys::APP_SETTINGS);
        
       /** 
         * @psalm-suppress MixedArrayAccess
         */
        return $settings[$setting_key] ?? null; 
    }
    
    /**
     * Generates a relative url usable as the value for href attributes of HTML
     * links (<a></a> or <link />) or as the value for src attributes of HTML
     * script, img tags and the likes. It prepends your application's base path
     * returned by $this->getAppBasePath() to the relative path it returns.
     *
     * A $controller_object variable is always available in all view and layout
     * files rendered by the renderView & renderLayout methods of this class.
     * The $controller_object hold a reference to the controller class instance
     * from which the render* method was called. You can use
     * $controller_object->makeLink($path) in your views & layouts to generate
     * relative urls for the appropriate HTML elements requiring such urls.
     *
     * @param string $path a relative path (not containing your application's base path)
     *                     you want to inject into the src or href attribute of an HTML
     *                     element
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function makeLink(string $path): string {
            
        return rtrim($this->getAppBasePath(), '/')  . '/' . ltrim($path, '/'); 
    }
    
    /**
     * Executes a PHP file and returns its output as a string. This file is
     * supposed to contain the layout template of your site.
     *
     * @param string $file_name name of the file (including extension eg. `read.php`)
     *                          containing valid php to be executed and returned as
     *                          string.
     * @param array<string, mixed> $data an array of data to be passed to the layout file. Each
     *                    key in this array is automatically converted to php
     *                    variables accessible in the layout file.
     *                    Eg. passing ['content'=>'yabadabadoo'] to this method
     *                    will result in a variable named $content (with a
     *                    value of 'yabadabadoo') being available in the layout
     *                    file (i.e. the file named $file_name).
     * @param bool $convertFileNotFoundToHttpNotFoundException true if you want this method to
     *                                                          throw the HttpNotFoundException
     *                                                          or false if you want this method 
     *                                                          to throw the FileNotFoundException
     *                                                          when the specified file contained
     *                                                          in $file_name can't be located
     * 
     * @throws \Slim\Exception\HttpNotFoundException
     * @throws \Rotexsoft\FileRenderer\FileNotFoundException
     * 
     * @psalm-suppress MixedInferredReturnType
     * @psalm-suppress InvalidReturnType
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function renderLayout( string $file_name, array $data = ['content'=>'Content should be placed here!'], bool $convertFileNotFoundToHttpNotFoundException=true ): string {

        $data['controller_object'] = $this;
        
        /**
         * @psalm-suppress MixedAssignment
         */
        $this->layout_renderer = $this->getContainerItem(ContainerKeys::LAYOUT_RENDERER); // get new instance for each call to this method renderLayout
        
        try {
            /** 
             * @psalm-suppress MixedReturnStatement
             * @psalm-suppress MixedMethodCall
             */
            return $this->layout_renderer->renderToString($file_name, $data);
            
        } catch (\Rotexsoft\FileRenderer\FileNotFoundException $ex) {
            
            if($convertFileNotFoundToHttpNotFoundException) {
                
                // Throw \Slim\Exception\HttpNotFoundException
                $this->forceHttp404(
                    $this->vespula_locale->gettext('error_layout_not_found'),
                    null, $ex
                );
                
            } else {
                
                // Throw \Rotexsoft\FileRenderer\FileNotFoundException
                throw $ex;
            }
        }
    }

    /**
     * Executes a PHP file and returns its output as a string. This file is
     * supposed to contain the output markup (usually html) for the current
     * controller action method being executed.
     *
     * @param string $file_name name of the file (including extension eg. `read.php`)
     *                          containing valid php to be executed and returned as
     *                          string.
     * @param array<string, mixed> $data an array of data to be passed to the view file. Each
     *                    key in this array is automatically converted to php
     *                    variables accessible in the view file.
     *                    Eg. passing ['content'=>'yabadabadoo'] to this method
     *                    will result in a variable named $content (with a
     *                    value of 'yabadabadoo') being available in the view
     *                    file (i.e. the file named $file_name).
     * @param bool $convertFileNotFoundToHttpNotFoundException true if you want this method to
     *                                                          throw the HttpNotFoundException
     *                                                          or false if you want this method 
     *                                                          to throw the FileNotFoundException
     *                                                          when the specified file contained
     *                                                          in $file_name can't be located
     * 
     * @throws \Slim\Exception\HttpNotFoundException
     * @throws \Rotexsoft\FileRenderer\FileNotFoundException
     * 
     * @psalm-suppress MixedInferredReturnType
     * @psalm-suppress InvalidReturnType
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function renderView( string $file_name, array $data = [], bool $convertFileNotFoundToHttpNotFoundException=true ): string {

        $parent_classes = [];
        $parent_class = get_parent_class($this);
        
        /**
         * @psalm-suppress MixedAssignment
         */
        $this->view_renderer = $this->getContainerItem(ContainerKeys::VIEW_RENDERER);  // get new instance for each call to this method renderView

        /**
         * @psalm-suppress RedundantCondition
         */
        while( $parent_class !== self::class && ($parent_class !== '' && $parent_class !== false) ) {

            $parent_classes[] =
                (new \ReflectionClass($parent_class))->getShortName();

            $parent_class = get_parent_class($parent_class);
        }

        //Try to prepend view folder for this controller.
        //It takes precedence over the view folder
        //for the base controller.
        $ds = DIRECTORY_SEPARATOR;
        
        /** @psalm-suppress UndefinedConstant */
        $path_2_view_files = SMVC_APP_ROOT_PATH.$ds.'src'.$ds.'views'.$ds;

        while ( $parent_class = array_pop($parent_classes) ) {

            $parent_class_folder = \SlimMvcTools\Functions\Str\toDashes($parent_class);

            /** @psalm-suppress MixedMethodCall */
            if(
                !$this->view_renderer->hasPath($path_2_view_files . $parent_class_folder)
                && file_exists($path_2_view_files . $parent_class_folder)
            ) {
                /** @psalm-suppress MixedMethodCall */
                $this->view_renderer->prependPath($path_2_view_files . $parent_class_folder);
            }
        }

        //finally add my view folder
        /** @psalm-suppress MixedMethodCall */
        if(
            $this->controller_name_from_uri !== ''
            && !$this->view_renderer->hasPath($path_2_view_files . $this->controller_name_from_uri)
            && file_exists($path_2_view_files . $this->controller_name_from_uri)
        ) {
            /** @psalm-suppress MixedMethodCall */
            $this->view_renderer->prependPath($path_2_view_files . $this->controller_name_from_uri);
        }

        $data['controller_object'] = $this;
        
        try {
            /** 
             * @psalm-suppress MixedReturnStatement
             * @psalm-suppress MixedMethodCall
             */
            return $this->view_renderer->renderToString($file_name, $data);
            
        } catch (\Rotexsoft\FileRenderer\FileNotFoundException $ex) {
            
            if($convertFileNotFoundToHttpNotFoundException) {
                
                // Throw \Slim\Exception\HttpNotFoundException
                $this->forceHttp404(
                    $this->vespula_locale->gettext('error_view_not_found'),
                    null, $ex
                );
                
            } else {
                
                // Throw \Rotexsoft\FileRenderer\FileNotFoundException
                throw $ex;
            }
        }
    }

    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function actionIndex(): ResponseInterface|string {

        //get the contents of the view first
        $view_str = $this->renderView('index.php', []);

        return $this->renderLayout( $this->layout_template_file_name, ['content'=>$view_str] );
    }

    /**
     * Display an HTML table containing all the potential MVC routes in the application
     *
     * @param bool $onlyPublicMethodsPrefixedWithAction true to include only public methods prefixed with `action`
     *                                                  or false to include all public methods
     * @param bool $stripActionPrefixFromMethodName true to strip the `action-` prefix from methods displayed or false to leave the `action-` prefix
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function actionRoutes($onlyPublicMethodsPrefixedWithAction=true, $stripActionPrefixFromMethodName=true): ResponseInterface|string {

        $resp = $this->getResponseObjForLoginRedirectionIfNotLoggedIn();

        if($resp instanceof \Psr\Http\Message\ResponseInterface) {

            return $resp;
        }

        ini_set('memory_limit', '256M');
        ini_set('max_execution_time', '0');

        /** @psalm-suppress RedundantCastGivenDocblockType */
        $view_str = $this->renderView(
            'controller-classes-by-action-methods-report.php',
            [
                'onlyPublicMethodsPrefixedWithAction'=> ((bool)$onlyPublicMethodsPrefixedWithAction),
                'stripActionPrefixFromMethodName'=> ((bool)$stripActionPrefixFromMethodName),
            ]
        );

        return $this->renderLayout( $this->layout_template_file_name, ['content'=>$view_str] );
    }

    /**
     * This method displays a login form if a user accesses it via a HTTP GET 
     * request or tries to log a user in if a user accesses it via a HTTP POST
     * request. If the login fails, the login form is returned with error messages
     * stating why the login failed.
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function actionLogin(): ResponseInterface|string {

        $data_4_login_view = [ 'error_message' => '', 'username' => '', 'password' => '', ];

        if( strtoupper($this->request->getMethod()) === 'GET' ) {

            //show login form
            //get the contents of the view first
            $view_str = $this->renderView($this->login_view_file_name, $data_4_login_view);

            return $this->renderLayout( $this->layout_template_file_name, ['content' => $view_str]);

        } else {

            //this is a POST request, process login
            $controller = $this->login_success_redirect_controller ?: 'base-controller';

            // SMVC_APP_AUTO_PREPEND_ACTION_TO_ACTION_METHOD_NAMES === true
            // means that links generated in this action do not need to be prefixed
            // with action- since when users click on them, the framework will 
            // automatically append action to the resolved method name
            // see \SlimMvcTools\MvcRouteHandler::__invoke(...)
            /** @psalm-suppress UndefinedConstant */
            $prepend_action = !SMVC_APP_AUTO_PREPEND_ACTION_TO_ACTION_METHOD_NAMES;
            $action = (
                $prepend_action 
                && !str_starts_with(mb_strtolower($this->login_success_redirect_action, 'UTF-8'), 'action')
            ) 
            ? 'action-' : '';

            $success_redirect_path =
                $this->makeLink("{$controller}/{$action}{$this->login_success_redirect_action}");

            $auth = $this->vespula_auth; //get the auth object

            /** @psalm-suppress MixedAssignment */
            $username = sMVC_GetSuperGlobal('post', 'username', '');

            /** @psalm-suppress MixedAssignment */
            $password = sMVC_GetSuperGlobal('post', 'password', '');
            $error_msg = '';

            if( $username === '' ) {
                /** 
                 * @psalm-suppress MixedOperand
                 */
                $error_msg .= $this->vespula_locale
                                   ->gettext('base_controller_action_login_empty_username_msg');
            }

            if( $password === '' ) {

                $error_msg .= (($error_msg === ''))? '' : '<br>';
                /** 
                 * @psalm-suppress MixedOperand
                 */
                $error_msg .= $this->vespula_locale->gettext('base_controller_action_login_empty_password_msg');
            }

            if( ($error_msg === '') ) {

                $credentials = [
                    'username'=> filter_var($username, FILTER_UNSAFE_RAW),
                    'password'=> $password, //Not sanitizing this. Sanitizing or
                                            //validating passwords should be app
                                            //specific & done during user creation. 
                                            //For example an app can be setup to 
                                            //allow only alphanumeric passwords 
                                            //with a specific list of allowed 
                                            //special characters.
                ];
                $msg = $this->doLogin($auth, $credentials, $success_redirect_path);

            } else {

                $msg = $error_msg;
            }

            /** 
             * @psalm-suppress UndefinedConstant
             * @psalm-suppress UndefinedFunction
             */
            if( sMVC_GetCurrentAppEnvironment() !== \SlimMvcTools\AppEnvironments::PRODUCTION ) {

                $msg .= '<br>'.nl2br(sMVC_DumpAuthinfo($auth), false);
            }

            if( $auth->isValid() ) {

                //re-direct
                /** @psalm-suppress MixedArgument */
                return $this->redirect($success_redirect_path, false, 302);
            } else {

                //re-display login form with error messages
                $data_4_login_view['error_message'] = $msg;

                /** @psalm-suppress MixedAssignment */
                $data_4_login_view['username'] = $username;

                /** @psalm-suppress MixedAssignment */
                $data_4_login_view['password'] = $password;

                //get the contents of the view first
                $view_str = $this->renderView($this->login_view_file_name, $data_4_login_view);

                return $this->renderLayout( $this->layout_template_file_name, ['content'=>$view_str] );
            }
        } // if( strtoupper($this->request->getMethod()) === 'GET' ) else {....}
    }
    
    /**
     * Tries to log a user into the application and returns a string containing
     * information about the result of the login operation.
     * 
     * @param \Vespula\Auth\Auth $auth object used to authenticate a user
     * 
     * @param array $credentials an array containing the user's username & password we want to authenticate
     * 
     * @param string $success_redirect_path a url (absolute or relative) to redirect the application to if
     *                                      the login is successful. It will be changed to the redirect
     *                                      url stored in session (if it exists)
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    protected function doLogin(\Vespula\Auth\Auth $auth, array $credentials, string &$success_redirect_path): string {
        
        $_msg = '';
        
        try {
            
            $potential_success_redirect_path = '';
            
            /** @psalm-suppress MixedArrayOffset */
            if( isset($_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT]) ) {

                ////////////////////////////////////////////////////////////////
                // There is an active session with a redirect url stored in it
                //
                // NOTE: we capture this value here because \Vespula\Auth\Auth->login()
                // calls session_regenerate_id(true) under the hood which will delete
                // old session data including this value we are capturing here.
                /** @psalm-suppress MixedAssignment */
                $potential_success_redirect_path = $_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT];
            }
            
            $auth->login($credentials); //try to login

            if( $auth->isValid() ) { // login successful

                /** 
                 * @psalm-suppress MixedArgument
                 * @psalm-suppress MixedMethodCall
                 * @psalm-suppress PossiblyInvalidOperand 
                 */
                $this->logger
                     ->info( 
                        "User `{$auth->getUsername()}` successfully logged in." . PHP_EOL .PHP_EOL
                     );
                
                /**
                 * @psalm-suppress MixedAssignment 
                 * @psalm-suppress MixedOperand
                 */
                $_msg = $this->vespula_locale->gettext('base_controller_do_login_auth_is_valid_msg');
                
                /** @psalm-suppress MixedAssignment */
                $success_redirect_path = 
                    ($potential_success_redirect_path !== '') 
                        ? $potential_success_redirect_path : $success_redirect_path;
                
                /** @psalm-suppress MixedArrayOffset */
                if( isset($_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT]) ) {

                    //since login is successful remove stored redirect url, 
                    //it has served its purpose & we'll be redirecting now.
                    unset($_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT]);
                }

                //since we are successfully logged in, resume session if any
                if (session_status() !== \PHP_SESSION_ACTIVE) { 
                    
                    $this->startSession();
                }

            } else {
                /**
                 * @psalm-suppress MixedAssignment 
                 * @psalm-suppress MixedOperand
                 */
                $_msg = $this->vespula_locale->gettext('base_controller_do_login_auth_not_is_valid_msg');

                /** 
                 * @psalm-suppress UndefinedFunction
                 * @psalm-suppress UndefinedConstant
                 */
                if( sMVC_GetCurrentAppEnvironment() !== \SlimMvcTools\AppEnvironments::PRODUCTION ) {
                    /** @psalm-suppress MixedOperand */
                    $_msg .=  '<br>' . $auth->getAdapter()->getError();
                }
            }
        } catch (\Vespula\Auth\Exception $vaExc) {

            $backendIssues = [
                'EXCEPTION_LDAP_CONNECT_FAILED', 
                'Could not bind to basedn',
                'LDAP extension not loaded',
                'Missing basedn in bind options',
                'Missing binddn in bind options',
                'Missing bindpw in bind options',
                'Missing filter in bind options',
                'Invalid data passed. Must be a filename or array of users',
            ];

            $usernamePswdMismatchIssues = [
                'The LDAP DN search failed',
                \Vespula\Auth\Adapter\Sql::ERROR_PASSWORD_COL,
                \Vespula\Auth\Adapter\Sql::ERROR_USERNAME_COL,
                'Invalid credentials array. Must have keys `username` and `password`.',
            ];
            
            /**
             * @psalm-suppress MixedAssignment 
             * @psalm-suppress MixedOperand
             */
            $_msg = $this->vespula_locale->gettext('base_controller_do_login_auth_v_auth_exception_general_msg');

            if(\in_array($vaExc->getMessage(), $backendIssues, true) || str_starts_with($vaExc->getMessage(), 'File not found ')) {
                /**
                 * @psalm-suppress MixedAssignment 
                 * @psalm-suppress MixedOperand
                 */
                $_msg = $this->vespula_locale->gettext('base_controller_do_login_auth_v_auth_exception_back_end_msg');
            }

            if(\in_array($vaExc->getMessage(), $usernamePswdMismatchIssues, true)) {
                /**
                 * @psalm-suppress MixedAssignment 
                 * @psalm-suppress MixedOperand
                 */
                $_msg = $this->vespula_locale->gettext('base_controller_do_login_auth_v_auth_exception_user_passwd_msg');
            }
            
            /** 
             * @psalm-suppress MixedArgument
             * @psalm-suppress MixedMethodCall
             * @psalm-suppress PossiblyInvalidOperand
             */
            $this->logger
                 ->error( 
                    \str_replace('<br>', PHP_EOL, $_msg)
                    . Utils::getThrowableAsStr($vaExc)
                 );

        } catch(\Exception $basExc) {
            /**
             * @psalm-suppress MixedAssignment 
             * @psalm-suppress MixedOperand
             */
            $_msg = $this->vespula_locale->gettext('base_controller_do_login_auth_exception_msg');

            /** 
             * @psalm-suppress MixedArgument
             * @psalm-suppress MixedMethodCall
             * @psalm-suppress PossiblyInvalidOperand
             */
            $this->logger
                 ->error(
                    \str_replace('<br>', PHP_EOL, $_msg)
                    . Utils::getThrowableAsStr($basExc)
                 );
        }
        /** @psalm-suppress MixedReturnStatement */
        return $_msg;
    }

    /**
     * Logs a user out of the application
     * 
     * @param mixed $show_status_on_completion any value that evaluates to true or false.
     *                                         When the value is true, the user will be
     *                                         redirected to actionLoginStatus(). When it
     *                                         is false, the user will be redirected to
     *                                         actionLogin()
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function actionLogout(mixed $show_status_on_completion = false): ResponseInterface {
        
        $auth = $this->vespula_auth;
        $logged_in_user = $this->isLoggedIn() ? $auth->getUsername() : '';
        $redirect_path = '';

        /** @psalm-suppress MixedArrayOffset */
        if(
            session_status() === \PHP_SESSION_ACTIVE
            && isset($_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT])
        ) {
            //there is an active session with a redirect url stored in it
            /** @psalm-suppress MixedAssignment */
            $redirect_path = $_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT];
        }
        
        $auth->logout(); //logout
        
        if( !$auth->isAnon() ) {

            //logout failed. Definitely redirect to actionLoginStatus
            $show_status_on_completion = true;
            
        } elseif ($logged_in_user !== '') {
            
            /** 
             * @psalm-suppress MixedArgument
             * @psalm-suppress MixedMethodCall
             * @psalm-suppress PossiblyInvalidOperand 
             */
            $this->logger
                 ->info( 
                    "User `{$logged_in_user}` successfully logged out" . PHP_EOL .PHP_EOL
                 );
        }

        if($redirect_path === '' || ((bool)$show_status_on_completion)) {
            
            // SMVC_APP_AUTO_PREPEND_ACTION_TO_ACTION_METHOD_NAMES === true
            // means that links generated in this action do not need to be prefixed
            // with action- since when users click on them, the framework will 
            // automatically append action to the resolved method name
            // see \SlimMvcTools\MvcRouteHandler::__invoke(...)
            /** @psalm-suppress UndefinedConstant */
            $prepend_action = !SMVC_APP_AUTO_PREPEND_ACTION_TO_ACTION_METHOD_NAMES;
            $action = ($prepend_action) ? 'action-' : '';
            $actn = ((bool)$show_status_on_completion) ? $action.'login-status' : $action.'login';

            $controller = $this->controller_name_from_uri;

            if( ($controller === '') ) {

                $controller = 'base-controller';
            }

            $redirect_path = $this->makeLink("/{$controller}/{$actn}");
        }
        
        //re-direct
        /** @psalm-suppress MixedArgument */
        return $this->redirect($redirect_path, false, 302);
    }
    
    /**
     * Displays the login status of the application
     * 
     * @psalm-suppress PossiblyUnusedMethod 
     * @psalm-suppress UnusedVariable
     */
    public function actionLoginStatus(): string {
        
        $msg = '';
        $auth = $this->vespula_auth;

        //Just get the current login status
        /** @psalm-suppress MixedAssignment */
        $msg = match (true) {
            $auth->isAnon() => $this->vespula_locale->gettext('base_controller_action_login_status_is_anon_msg'),
            $auth->isIdle() => $this->vespula_locale->gettext('base_controller_action_login_status_is_idle_msg'),
            $auth->isExpired() => $this->vespula_locale->gettext('base_controller_action_login_status_is_expired_msg'),
            $auth->isValid() => $this->vespula_locale->gettext('base_controller_action_login_status_is_valid_msg'),
            default => $this->vespula_locale->gettext('base_controller_action_login_status_unknown_msg'),
        };

        /** 
         * @psalm-suppress UndefinedConstant
         * @psalm-suppress UndefinedFunction
         */
        if( sMVC_GetCurrentAppEnvironment() !== \SlimMvcTools\AppEnvironments::PRODUCTION ) {
            /** @psalm-suppress MixedOperand */
            $msg .= '<br>'.nl2br(sMVC_DumpAuthinfo($auth), false);
        }

        //get the contents of the view first
        $view_str = $this->renderView( 'login-status.php', ['message'=>$msg, 'is_logged_in'=>$this->isLoggedIn()] );

        return $this->renderLayout( $this->layout_template_file_name, ['content'=>$view_str] );
    }

    /**
     * Checks if a user is logged in
     * 
     * @return bool true if user is logged in, false otherwise
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function isLoggedIn(): bool {
        
        return ($this->vespula_auth->isValid());
    }

    /**
     * Return a response object (an instance of \Psr\Http\Message\ResponseInterface)
     * if the user is not logged in (The url the user is currently accessing will be
     * stored in $_SESSION with the key `static::SESSN_PARAM_LOGIN_REDIRECT`. Upon
     * a successful login, the user will be redirected back to the current url in
     * $this->actionLogin().
     *
     * False is returned if the user is logged in and there is no need to redirect to
     * the login page
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function getResponseObjForLoginRedirectionIfNotLoggedIn(): bool|\Psr\Http\Message\ResponseInterface {

        if( !$this->isLoggedIn() ) {

            $this->storeCurrentUrlForLoginRedirection();

            $controller = $this->controller_name_from_uri;

            if( ($controller === '') ) {

                $controller = 'base-controller';
            }

            // SMVC_APP_AUTO_PREPEND_ACTION_TO_ACTION_METHOD_NAMES === true
            // means that links generated in this action do not need to be prefixed
            // with action- since when users click on them, the framework will 
            // automatically append action to the resolved method name
            // see \SlimMvcTools\MvcRouteHandler::__invoke(...)
            /** @psalm-suppress UndefinedConstant */
            $action = (SMVC_APP_AUTO_PREPEND_ACTION_TO_ACTION_METHOD_NAMES) ? 'login' : 'action-login';
            $redr_path = $this->makeLink("/{$controller}/$action");

            return $this->redirect($redr_path, false, 302);
        }

        return false;
    }

    /**
     * This action gets called before the actual action* method that matches
     * the request uri is executed. Use this method to perform some tasks that
     * should be done before your action method is executed. See
     * MvcRouteHandler->__invoke(...) to see how this method is called
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function preAction(): ResponseInterface {

        return $this->response;
    }

    /**
     * This action gets called after the actual action* method that matches
     * the request uri is executed. Use this method to perform some tasks that
     * should be done after your action method is executed. See
     * MvcRouteHandler->__invoke(...) to see how this method is called.
     *
     * @param \Psr\Http\Message\ResponseInterface $response response returned
     *                                                      from the action method
     *                                                      that was executed to handle
     *                                                      the matched route in your application
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function postAction(\Psr\Http\Message\ResponseInterface $response): ResponseInterface {

        return $response;
    }

    /**
     * Stores the current uri (the relative part of the uri) in session
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function storeCurrentUrlForLoginRedirection(): static {

        /** @psalm-suppress RedundantCast */
        if(
            in_array(
                strtolower($this->action_name_from_uri),
                [
                    'login', 'action-login', 'actionlogin', 'action_login',
                    'logout', 'action-logout', 'actionlogout', 'action_logout'
                ],
                true
            )
        ) { return $this; }

        // Use the uri to grab the query string & the fragment part 
        // (i.e. the part that starts with #)
        // we will append them to the app-base-path + controller + action
        $uri = $this->request->getUri();
        $fragment = $uri->getFragment();
        $query = $uri->getQuery();
        $path = $uri->getPath();
        $curr_url = $path
                    . ( ($query !== '') ? '?' . $query : '' )
                    . ( ($fragment !== '') ? '#' . $fragment : '' );

        //start a new session if none exists
        if(session_status() !== \PHP_SESSION_ACTIVE) {
            
            $this->startSession();
        }

        //store current url in session
        /** @psalm-suppress MixedArrayOffset */
        $_SESSION[self::SESSN_PARAM_LOGIN_REDIRECT] = $curr_url;
        
        return $this;
    }

    /**
     * Gets an item with the specified key from the application's container
     * 
     * @return mixed
     *
     * @throws \Slim\Exception\HttpInternalServerErrorException
     */
    public function getContainerItem(string $item_key_in_container) {

        if( $this->getContainer()->has($item_key_in_container) ) {

            return $this->getContainer()->get($item_key_in_container);

        } else {

            $msg = "ERROR: The item with the key named `$item_key_in_container` does not exist in"
                 . " the container associated with `" . static::class . "` ."
                 . PHP_EOL;
            
            throw Utils::createSlimHttpExceptionWithLocalizedDescription(
                $this->getContainer(),
                \SlimMvcTools\SlimHttpExceptionClassNames::HttpInternalServerErrorException,
                $this->request,
                $msg
            );
        }
    }

    public function getContainer(): \Psr\Container\ContainerInterface {

        return $this->container;
    }
    
    /**
     * Call this method to trigger the HTTP 400 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp400(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpBadRequestException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }
    
    /**
     * Call this method to trigger the HTTP 401 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp401(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpUnauthorizedException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }
    
    /**
     * Call this method to trigger the HTTP 403 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp403(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpForbiddenException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }
    
    /**
     * Call this method to trigger the HTTP 404 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp404(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpNotFoundException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }
    
    /**
     * Call this method to trigger the HTTP 405 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp405(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpMethodNotAllowedException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }
    
    /**
     * Call this method to trigger the HTTP 410 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp410(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpGoneException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }

    /**
     * Call this method to trigger the HTTP 429 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp429(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpTooManyRequestsException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }

    /**
     * Call this method to trigger the HTTP 500 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp500(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpInternalServerErrorException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }
    
    /**
     * Call this method to trigger the HTTP 501 handler
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function forceHttp501(string $message, ?ServerRequestInterface $request=null, ?\Throwable $previous_exception = null): void {
        
        throw Utils::createSlimHttpExceptionWithLocalizedDescription(
            $this->getContainer(),
            \SlimMvcTools\SlimHttpExceptionClassNames::HttpNotImplementedException,
            ($request ?? $this->request),
            $message, $previous_exception
        );
    }
    
    /**
     * @param string $html the html to be returned in response to the current Ajax request
     * @param int $status an http status code https://en.wikipedia.org/wiki/List_of_HTTP_status_codes
     * 
     * @return ResponseInterface response object with html content in the body
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function responseWithContentTypeHtml(string $html, int $status = 200): ResponseInterface {
        
        $this->response->getBody()->write($html);
        
        /** @psalm-suppress MixedArgument */
        return $this->response
                    ->withStatus($status)
                    ->withHeader(
                        static::RESPONSE_CONTENT_TYPE_HEADER_KEY,
                        static::RESPONSE_CONTENT_TYPE_HTML
                    );
    }

    /**
     * Return a CSV formatted string in a response object
     * 
     * @param string $content   A CSV formatted string
     * 
     * @param string $filename  The default file name the CSV response will be
     *                          saved as by the client (typically a web browser)
     *                          that receives the response
     * 
     * @param int $status       HTTP status code to be set on the response object
     *                          to be returned
     * 
     * @return ResponseInterface response object with csv data in the body
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function responseWithContentTypeCsv(string $content, string $filename, int $status = 200): ResponseInterface {
        
        $this->response->getBody()->write($content);
        
        /** @psalm-suppress MixedArgument */
        return $this->response->withHeader(
                                static::RESPONSE_CONTENT_TYPE_HEADER_KEY,
                                static::RESPONSE_CONTENT_TYPE_CSV
                              )
                              ->withHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                              ->withStatus($status);
    }

    /**
     * Converts an array or string into a response object with the array data in JSON format or the string AS IS inside the response object
     * 
     * @param array|string $data Data to be converted into JSON to be embedded in the response's body or a string containing valid JSON to be embedded in the response's body.
     *                           (The caller of this method is responsible for ensuring that the string contains valid JSON)
     * @param int $status HTTP status code to be set on the response object to be returned
     * 
     * @return ResponseInterface response object with JSON data in the body
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function responseWithContentTypeJson(array|string $data, int $status = 200): ResponseInterface {
        
        $jsonData = (\is_array($data)) ? \json_encode($data, JSON_PRETTY_PRINT) : $data;
        $jsonConversionFailureErrorMsg = 'could not convert response data to json';
        
        $this->response
             ->getBody()
             ->write(
                ($jsonData === false)
                ? $jsonConversionFailureErrorMsg
                : $jsonData
             );
        
        if($jsonData === false) {
            
            $this->logError(
                $jsonConversionFailureErrorMsg 
                . PHP_EOL . \var_export($data, true)
            );
            
            /** @psalm-suppress MixedArgument */
            return $this->response
                        ->withHeader(
                            static::RESPONSE_CONTENT_TYPE_HEADER_KEY,
                            static::RESPONSE_CONTENT_TYPE_JSON
                        )
                        ->withStatus(500, $jsonConversionFailureErrorMsg);
        }
        
        /** @psalm-suppress MixedArgument */
        return $this->response
                    ->withHeader(
                        static::RESPONSE_CONTENT_TYPE_HEADER_KEY,
                        static::RESPONSE_CONTENT_TYPE_JSON
                    )
                    ->withStatus($status);
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     * @psalm-suppress UndefinedFunction
     */
    public function isAppInDevMode(): bool {
        
        return sMVC_GetCurrentAppEnvironment() === \SlimMvcTools\AppEnvironments::DEV;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     * @psalm-suppress UndefinedFunction
     */
    public function isAppInProductionMode(): bool {
        
        return sMVC_GetCurrentAppEnvironment() === \SlimMvcTools\AppEnvironments::PRODUCTION;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     * @psalm-suppress UndefinedFunction
     */
    public function isAppInStagingMode(): bool {
        
        return sMVC_GetCurrentAppEnvironment() === \SlimMvcTools\AppEnvironments::STAGING;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     * @psalm-suppress UndefinedFunction
     */
    public function isAppInTestingMode(): bool {
        
        return sMVC_GetCurrentAppEnvironment() === \SlimMvcTools\AppEnvironments::TESTING;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function isDeleteRequest(): bool {
        
        return \strtoupper($this->request->getMethod()) === 'DELETE';
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function isGetRequest(): bool {
        
        return \strtoupper($this->request->getMethod()) === 'GET';
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function isOptionsRequest(): bool {
        
        return \strtoupper($this->request->getMethod()) === 'OPTIONS';
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function isPatchRequest(): bool {
        
        return \strtoupper($this->request->getMethod()) === 'PATCH';
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function isPostRequest(): bool {
        
        return \strtoupper($this->request->getMethod()) === 'POST';
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function isPutRequest(): bool {
        
        return \strtoupper($this->request->getMethod()) === 'PUT';
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function logError(string $logMessage): static {
        
        $this->getLogger()->error($logMessage);
        
        return $this;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function logInfo(string $logMessage): static {
        
        $this->getLogger()->info($logMessage);
        
        return $this;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function logNotice(string $logMessage): static {
        
        $this->getLogger()->notice($logMessage);
        
        return $this;
    }
    
    /**
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function logWarning(string $logMessage): static {
        
        $this->getLogger()->warning($logMessage);
        
        return $this;
    }

    /**
     * Redirect to a different url
     * 
     * @psalm-suppress PossiblyUnusedMethod
     */
    public function redirect(string $url, bool $callMakeLink=true, int $status = 302): ResponseInterface {

        return $this->response
                    ->withStatus($status)
                    ->withHeader('Location', $callMakeLink ? $this->makeLink($url) : $url);
    }
}
