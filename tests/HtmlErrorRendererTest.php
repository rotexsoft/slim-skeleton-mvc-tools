<?php
declare(strict_types=1);

use \SlimMvcTools\ContainerKeys,
    \SlimMvcTools\AppSettingsKeys;

/**
 * Description of HtmlErrorRendererTest
 *
 * @author rotimi
 */
class HtmlErrorRendererTest extends \PHPUnit\Framework\TestCase {

    use BaseControllerDependenciesTrait;
    
    protected function setUp(): void {
        
        parent::setUp();
    }
    
    protected function tearDown(): void {
        
        parent::tearDown();
    }
    
    public function testThat___invoke_And_setDefaultErrorTitle_And_setDefaultErrorDescription_WorkAsExpected() {
        
        $html_renderer_no_template_file = new \SlimMvcTools\HtmlErrorRenderer('');
        $http_exception = new \Slim\Exception\HttpNotFoundException($this->newRequest(), 'Yoooooooo');
        $non_http_exception = new \Exception('Yaaaaaaaaa');
        $display_error_details = true;
        
        // Render HTTP Exception
        $result = $html_renderer_no_template_file($http_exception, $display_error_details);
        
        self::assertStringContainsString(
            $http_exception->getTitle(), 
            $result
        );
        self::assertStringContainsString(
            'A website error has occurred. Sorry for the temporary inconvenience.', 
            $result
        );
        self::assertStringContainsString(
            '<h2>Details</h2>', 
            $result
        );
        self::assertStringContainsString(
            sprintf('<div><strong>Type:</strong> %s</div>', get_class($http_exception)), 
            $result
        );
        self::assertStringContainsString(
            sprintf('<div><strong>Code:</strong> %s</div>', $http_exception->getCode()), 
            $result
        );
        self::assertStringContainsString(
            sprintf('<div><strong>Message:</strong> %s</div>', htmlentities($http_exception->getMessage())), 
            $result
        );
        self::assertStringContainsString(
            sprintf('<div><strong>File:</strong> %s</div>', $http_exception->getFile()), 
            $result
        );
        self::assertStringContainsString(
            sprintf('<div><strong>Line:</strong> %s</div>', $http_exception->getLine()), 
            $result
        );
        self::assertStringContainsString(
            '<h2>Trace</h2>', 
            $result
        );
        self::assertStringContainsString(
            sprintf('<pre>%s</pre>', nl2br(htmlentities($http_exception->getTraceAsString()), false) ), 
            $result
        );
        //self::assertStringContainsString($needle, $result);
        
        // Render Non-HTTP Exception
        self::assertSame($html_renderer_no_template_file, $html_renderer_no_template_file->setDefaultErrorTitle('DefaultErrorTitle'));
        self::assertSame($html_renderer_no_template_file, $html_renderer_no_template_file->setDefaultErrorDescription('DefaultErrorDescription'));
        
        $result2 = $html_renderer_no_template_file($non_http_exception, $display_error_details);
        self::assertStringContainsString(
            'DefaultErrorTitle', 
            $result2
        );
        self::assertStringContainsString(
            'DefaultErrorDescription', 
            $result2
        );
        
        $result2b = $html_renderer_no_template_file($non_http_exception, false);
        self::assertStringContainsString(
            'DefaultErrorTitle', 
            $result2b
        );
        self::assertStringContainsString(
            'DefaultErrorDescription', 
            $result2b
        );
        
        $result3 = $html_renderer_no_template_file($http_exception, !$display_error_details);
        self::assertStringNotContainsString(
            'DefaultErrorTitle', 
            $result3
        );
        self::assertStringNotContainsString(
            'DefaultErrorDescription', 
            $result3
        );
        
        self::assertStringContainsString(
            $http_exception->getTitle(), 
            $result3
        );
        self::assertStringContainsString(
            $http_exception->getDescription(), 
            $result3
        );
        
        $container = $this->getContainer();
        
        // Test that when valid file is passed, the file is used to render
        $error_template_file = $container->get(ContainerKeys::APP_SETTINGS)[AppSettingsKeys::ERROR_TEMPLATE_FILE_PATH];
        $html_renderer_with_template_file = new \SlimMvcTools\HtmlErrorRenderer(
            $error_template_file
        );
        $result4 = $html_renderer_with_template_file($http_exception, !$display_error_details);
        self::assertStringContainsString(
            '<a href="#" onclick="window.history.go(-1)">Go Back Yooooooooooo</a>', 
            $result4
        );
    }
    
    public function testThatGetContainerAndSetContainerWorkAsExpected() {
        
        $html_renderer_no_template_file = new \SlimMvcTools\HtmlErrorRenderer('');
        
        self::assertNull($html_renderer_no_template_file->getContainer());
        
        $contaner1 = $this->getContainer();
        $contaner2 = $this->getContainer([AppSettingsKeys::DISPLAY_ERROR_DETAILS => false]);
        
        $html_renderer_no_template_file->setContainer($contaner1);
        self::assertSame($contaner1, $html_renderer_no_template_file->getContainer());
        self::assertNotSame($contaner2, $html_renderer_no_template_file->getContainer());
        
        $html_renderer_no_template_file->setContainer($contaner2);
        self::assertSame($contaner2, $html_renderer_no_template_file->getContainer());
        self::assertNotSame($contaner1, $html_renderer_no_template_file->getContainer());
    }
    
    public function testThatRenderHtmlBodyWorkAsExpected() {
        
        ///////////////////////////////////////////////////////////////////////
        // Test rendering with no error template file specified and when a 
        // non-existent error template file is specified
        ///////////////////////////////////////////////////////////////////////
        $html_renderer_no_template_file = new \SlimMvcTools\HtmlErrorRenderer('');
        $html_renderer_non_existent_template_file = new \SlimMvcTools\HtmlErrorRenderer(
            __DIR__ . DIRECTORY_SEPARATOR . 'non-exitent-file.html'
        );
        $title1 = 'Title No Error';
        $html1 = '<b>Yahoo!</b>';
        
        // see \Slim\Error\Renderers\HtmlErrorRenderer->renderHtmlBody(string $title = '', string $html = ''): string
        $expected_ret_val_no_error_template_file = sprintf(
            '<!doctype html>' .
            '<html lang="en">' .
            '    <head>' .
            '        <meta charset="utf-8">' .
            '        <meta name="viewport" content="width=device-width, initial-scale=1">' .
            '        <title>%s</title>' .
            '        <style>' .
            '            body{margin:0;padding:30px;font:12px/1.5 Helvetica,Arial,Verdana,sans-serif}' .
            '            h1{margin:0;font-size:48px;font-weight:normal;line-height:48px}' .
            '            strong{display:inline-block;width:65px}' .
            '        </style>' .
            '    </head>' .
            '    <body>' .
            '        <h1>%s</h1>' .
            '        <div>%s</div>' .
            '        <a href="#" onclick="window.history.go(-1)">Go Back</a>' .
            '    </body>' .
            '</html>',
            $title1,
            $title1,
            $html1
        );
        
        self::assertEquals(
            $expected_ret_val_no_error_template_file,
            $html_renderer_no_template_file->renderHtmlBody($title1, $html1)
        );
        
        self::assertEquals(
            $expected_ret_val_no_error_template_file,
            $html_renderer_non_existent_template_file->renderHtmlBody($title1, $html1)
        );
        
        ///////////////////////////////////////////////////////////////////////
        // Test rendering with error template file specified (.html & .php)
        ///////////////////////////////////////////////////////////////////////
        $custom_base_path = '/path/with/trailing/forward/slash/';
        $custom_container_with_trailing_slash_base_path = $this->getContainer([
            AppSettingsKeys::APP_BASE_PATH => $custom_base_path,
        ]); 
        
        $html_renderer_php_template_file = new \SlimMvcTools\HtmlErrorRenderer(
            SMVC_APP_ROOT_PATH 
            . DIRECTORY_SEPARATOR . 'src' 
            . DIRECTORY_SEPARATOR . 'layout-templates' 
            . DIRECTORY_SEPARATOR .'error-template.php'
        );
        $html_renderer_html_template_file = new \SlimMvcTools\HtmlErrorRenderer(
            SMVC_APP_ROOT_PATH 
            . DIRECTORY_SEPARATOR . 'src' 
            . DIRECTORY_SEPARATOR . 'layout-templates' 
            . DIRECTORY_SEPARATOR .'error-template.html'
        );
        $title2 = 'Title No Error 2';
        $html2 = '<b>Yahoo 2!</b>';
        
        //self::assertStringContainsString($needle, $haystack)
        $assertStringContainsString = self::assertStringContainsString(...);
        
        $perform_assertions = function(callable $comparator, string $result_from_render)use($title2, $html2):void {
            
            $needle1 = "<title>{$title2}</title>";
            $needle2 = '<!-- title injected by \SlimMvcTools\HtmlErrorRenderer->renderHtmlBody(string $title = \'\', string $html = \'\') -->';
            $needle3 = "<h1>{$title2}</h1>";
            $needle4 = "<div>{$html2}</div>";
            $needle5 = '<a href="#" onclick="window.history.go(-1)">Go Back Yooooooooooo</a>';
            
            $comparator($needle1, $result_from_render);
            $comparator($needle2, $result_from_render);
            $comparator($needle3, $result_from_render);
            $comparator($needle4, $result_from_render);
            $comparator($needle5, $result_from_render);
        };
        
        $perform_assertions(
            $assertStringContainsString,
            $html_renderer_php_template_file->renderHtmlBody($title2, $html2)
        );
        
        $perform_assertions(
            $assertStringContainsString,
            $html_renderer_html_template_file->renderHtmlBody($title2, $html2)
        );
        
        ///////////////////////////////////////////////////////////////////
        // add container with different base path setting
        // Need to test the rendered php file using this new container
        $html_renderer_php_template_file->setContainer(
            $custom_container_with_trailing_slash_base_path
        );
        
        $rendered_php_file = $html_renderer_php_template_file->renderHtmlBody($title2, $html2);
        $perform_assertions(
            $assertStringContainsString, $rendered_php_file
        );
        $expected_custom_base_path = \substr($custom_base_path, 0, -1);
        self::assertStringNotContainsString($custom_base_path, $rendered_php_file);
        self::assertStringContainsString("<div>{{APP_BASE_PATH}} is <strong>{$expected_custom_base_path}</strong></div>", $rendered_php_file);
    }
    
    public function testThatGetContainerItemWorkAsExpected() {
        
        $html_renderer_no_template_file = new \SlimMvcTools\HtmlErrorRenderer('');
        
        self::assertNull($html_renderer_no_template_file->getContainerItem(ContainerKeys::LOCALE_OBJ)); // no container
        self::assertEquals($html_renderer_no_template_file->getContainerItem(ContainerKeys::LOCALE_OBJ, -777), -777); // no container with fallback value of -777
        
        $contaner1 = $this->getContainer();
        
        $html_renderer_no_template_file->setContainer($contaner1);
        self::assertNotNull($html_renderer_no_template_file->getContainerItem(ContainerKeys::LOCALE_OBJ));
        self::assertNotNull($html_renderer_no_template_file->getContainerItem(ContainerKeys::LOCALE_OBJ, -777));
        self::assertInstanceOf(
            \Vespula\Locale\Locale::class, 
            $html_renderer_no_template_file->getContainerItem(ContainerKeys::LOCALE_OBJ)
        );
        self::assertInstanceOf(
            \Vespula\Locale\Locale::class, 
            $html_renderer_no_template_file->getContainerItem(ContainerKeys::LOCALE_OBJ, -777)
        );
    }
    
    public function testThatGetLocalizedTextWorkAsExpected() {
        
        $html_renderer_no_template_file = new \SlimMvcTools\HtmlErrorRenderer('');
        
        // No container set on renderer scenario
        self::assertEquals('', $html_renderer_no_template_file->getLocalizedText('NON_EXISTENT_TEXT_IN_LOCALE_FILE')); // should return default fall back text which is ''
        self::assertEquals('fallback text', $html_renderer_no_template_file->getLocalizedText('NON_EXISTENT_TEXT_IN_LOCALE_FILE', 'fallback text')); // should return specified fall back text
        
        $html_renderer_no_template_file->setContainer($this->getContainer());
        
        // Container set on renderer scenario
        self::assertEquals('', $html_renderer_no_template_file->getLocalizedText('NON_EXISTENT_TEXT_IN_LOCALE_FILE')); // should return default fall back text which is ''
        self::assertEquals('fallback text', $html_renderer_no_template_file->getLocalizedText('NON_EXISTENT_TEXT_IN_LOCALE_FILE', 'fallback text')); // should return specified fall back text
        self::assertEquals('Home', $html_renderer_no_template_file->getLocalizedText('main_template_text_home')); // should return text from locale file
        self::assertEquals('English', $html_renderer_no_template_file->getLocalizedText('base_controller_text_english', 'fallback text')); // should return text from locale file
    }
}
