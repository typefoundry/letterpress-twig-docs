<?php

namespace Typefoundry\LetterpressTwigDocs\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Typefoundry\Letterpress\Component\BuiltinComponents;
use Typefoundry\Letterpress\Highlight\CodeHighlighter;
use Typefoundry\Letterpress\Inspection\Lint\EmailWarning;
use Typefoundry\LetterpressTwigDocs\SiteBuilder;
use Typefoundry\LetterpressTwigDocs\TwigEngine;

/**
 * The Markdown: a page for each built-in component, its examples render without a warning.
 */
final class ExamplesTest extends TestCase
{
    private static ?TwigEngine $engine = null;

    public function testEachBuiltinComponentHasAPage(): void
    {
        $grouped = array_merge(...array_values(SiteBuilder::COMPONENT_GROUPS));
        self::assertEqualsCanonicalizing(BuiltinComponents::names(), $grouped, 'The groups of the sidebar list the built-in components, each once');
        $written = array_map(static fn (string $file): string => basename($file, '.md'), glob(\dirname(__DIR__).'/components/*.md') ?: []);
        self::assertEqualsCanonicalizing($grouped, $written, 'Each component has its components/<Name>.md');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function demos(): iterable
    {
        $site = new SiteBuilder(\dirname(__DIR__), new TwigEngine());
        foreach ($site->pages() as $page) {
            foreach (SiteBuilder::demos($site->markdown($page)) as $index => $source) {
                yield $page.' #'.$index => [$source];
            }
        }
    }

    #[DataProvider('demos')]
    public function testDemoRendersWithoutWarnings(string $source): void
    {
        $engine = self::$engine ??= new TwigEngine();
        $rendered = $engine->render(SiteBuilder::demoTemplate($source), 'demo');

        $warnings = array_map(
            static fn (EmailWarning $warning): string => $warning->message,
            array_filter($rendered->warnings, static fn (EmailWarning $warning): bool => EmailWarning::INFO !== $warning->level),
        );
        self::assertSame([], array_values($warnings));

        // The Twig tab of the example: the same tags with the prefix
        $prefixed = TwigEngine::prefixedTags($source);
        self::assertStringContainsString('<twig:', $prefixed);
        self::assertSame($rendered->html, $engine->render(SiteBuilder::demoTemplate($prefixed), 'demo')->html);
    }

    public function testStyleOfADemoGoesToTheHead(): void
    {
        $template = SiteBuilder::demoTemplate("<Style>.x { color: red; }</Style>\n<Text class=\"x\">A</Text>");

        self::assertStringContainsString('</Style><Style>.x { color: red; }</Style>', $template);
        self::assertStringContainsString('<Container class="lp-demo"><Text class="x">A</Text>', $template);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function code(): iterable
    {
        foreach (glob(\dirname(__DIR__).'/{*,components/*}.md', \GLOB_BRACE) ?: [] as $file) {
            preg_match_all('/^```(\w+)\n(.*?)^```$/ms', (string) file_get_contents($file), $blocks, \PREG_SET_ORDER);
            foreach ($blocks as $index => [, $language, $code]) {
                yield basename($file).' #'.$index.' '.$language => [$language, $code];
            }
        }
    }

    #[DataProvider('code')]
    public function testTheHighlighterKeepsTheCode(string $language, string $code): void
    {
        self::assertSame($code, html_entity_decode(strip_tags(CodeHighlighter::highlight($code, $language)), \ENT_QUOTES | \ENT_HTML5));
    }
}
