<?php
declare(strict_types=1);

namespace SlimMvcTools;

/**
 * Description of XmlErrorRenderer
 *
 * @psalm-suppress UnusedClass
 * @author rotimi
 */
class XmlErrorRenderer extends \Slim\Error\Renderers\XmlErrorRenderer {
    
    use BaseErrorRendererTrait;
}
