<?php

namespace Typefoundry\LetterpressTwigDocs;

use Typefoundry\Letterpress\RenderedEmail;
use Typefoundry\Letterpress\Twig\EmailRenderer;
use Typefoundry\Letterpress\Twig\EmailRendererBuilder;

/**
 * Twig, both of its syntaxes: <Button> and <twig:Button>.
 */
final class TwigEngine implements DocsEngine
{
    private readonly EmailRenderer $renderer;

    public function __construct()
    {
        // As the documentation is read: with Tailwind, the classes of the examples are their props
        $this->renderer = EmailRendererBuilder::create()->enableTailwind()->build();
    }

    public function render(string $template, string $name): RenderedEmail
    {
        return $this->renderer->renderString($template, name: $name);
    }

    public function tabs(string $source): array
    {
        return [
            'jsx' => ['label' => 'JSX Twig', 'tooltip' => 'Twig in the style of JSX: tags without a prefix', 'code' => $source],
            'twig' => ['label' => 'Twig', 'tooltip' => 'Tags with the twig: prefix', 'code' => self::prefixedTags($source)],
        ];
    }

    public function language(): string
    {
        return 'twig';
    }

    /**
     * The tags of the components with the prefix of Symfony UX: <Button> → <twig:Button>; <TD> stays HTML.
     */
    public static function prefixedTags(string $source): string
    {
        return (string) preg_replace('#<(/?)(?=[A-Z][A-Za-z0-9_]*[a-z])#', '<$1twig:', $source);
    }
}
