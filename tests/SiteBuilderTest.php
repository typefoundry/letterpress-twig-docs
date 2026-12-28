<?php

namespace Typefoundry\LetterpressTwigDocs\Tests;

use PHPUnit\Framework\TestCase;
use Typefoundry\LetterpressTwigDocs\SiteBuilder;
use Typefoundry\LetterpressTwigDocs\TwigEngine;

final class SiteBuilderTest extends TestCase
{
    private const REPOSITORY = 'https://github.com/acme/docs';

    private static string $target;

    public static function setUpBeforeClass(): void
    {
        self::$target = sys_get_temp_dir().'/letterpress-site-'.bin2hex(random_bytes(4));
        (new SiteBuilder(\dirname(__DIR__), new TwigEngine(), self::REPOSITORY))->build(self::$target);
    }

    public static function tearDownAfterClass(): void
    {
        exec('rm -rf '.escapeshellarg(self::$target));
    }

    public function testEveryLinkLeadsToAFileAndASection(): void
    {
        $broken = [];
        $files = [...glob(self::$target.'/*.html') ?: [], ...glob(self::$target.'/components/*.html') ?: []];
        self::assertCount(\count((new SiteBuilder(\dirname(__DIR__), new TwigEngine()))->pages()), $files);
        foreach ($files as $file) {
            // The e-mails of the examples are in srcdoc: their links are not of the site
            $html = (string) preg_replace('/ srcdoc="[^"]*"/', '', (string) file_get_contents($file));
            preg_match_all('/<(?:a|link|script)\b[^>]*?\s(?:href|src)="([^"]*)"/', $html, $links);
            foreach (array_unique($links[1]) as $link) {
                if (1 === preg_match('/^(?:https?|data|mailto):/', $link)) {
                    continue;
                }
                [$path, $id] = explode('#', html_entity_decode($link), 2) + [1 => ''];
                $path = '' === $path ? $file : \dirname($file).'/'.explode('?', $path)[0];
                if (str_starts_with($link, '/') || !is_file($path) || ('' !== $id && !str_contains((string) file_get_contents($path), ' id="'.$id.'"'))) {
                    $broken[] = basename($file).': '.$link;
                }
            }
        }
        self::assertSame([], $broken);
    }

    /**
     * The columns only move the blocks: no text, example or code of the Markdown is lost.
     */
    public function testTheCodeIsBesideItsText(): void
    {
        $site = new SiteBuilder(\dirname(__DIR__), new TwigEngine());
        foreach ($site->pages() as $page) {
            $markdown = $site->markdown($page);
            $html = (string) file_get_contents(self::$target.'/'.$page.'.html');
            self::assertDoesNotMatchRegularExpression('/<!--(?:code|preview)-/', $html, $page);
            self::assertSame(preg_match_all('/^```\w*\n.*?^```$/ms', $markdown), substr_count($html, 'data-code-block>'), $page);
            self::assertSame(\count(SiteBuilder::demos($markdown)), substr_count($html, 'data-demo-card>'), $page);
            $prose = (string) preg_replace('/^```.*?^```$/ms', '', $markdown);
            self::assertSame(preg_match_all('/^- /m', $prose), preg_match_all('/<li>/', (string) preg_replace(['/ srcdoc="[^"]*"/', '/^.*<article/s'], '', $html)), $page);
            self::assertSame(preg_match_all('/^\|[ :]*-[-| :]*\|$/m', $prose), substr_count($html, 'class="table-frame"'), $page);
        }

        // "The columns are equal…" introduces the second example, "Three in a line…" is about it
        $row = (string) file_get_contents(self::$target.'/components/Row.html');
        self::assertMatchesRegularExpression('#<h2 id="widths-and-lines".*?</h2>\s*<div class="step"><div class="step-text"><p>The columns are equal.*?data-demo-card.*?<p>Three in a line.*?</div><div class="step-code"><div class="code-block"#s', $row);
    }

    public function testTheFilesOfTheRepository(): void
    {
        $html = (string) file_get_contents(self::$target.'/index.html');
        self::assertStringContainsString('<a href="'.self::REPOSITORY.'/blob/HEAD/examples/symfony">Symfony</a>', $html);
        // Of another repository: its path only
        self::assertStringContainsString('<span class="file-link" title="letterpress-twig/examples">', $html);
    }

    public function testTheTextForTheAgents(): void
    {
        $llms = (string) file_get_contents(self::$target.'/llms.txt');
        self::assertStringStartsWith("# Letterpress\n\n> HTML emails ", $llms);
        preg_match_all('~\]\(https://acme\.github\.io/docs/([^)]+)\): \S~', $llms, $links);
        $pages = (new SiteBuilder(\dirname(__DIR__), new TwigEngine()))->pages();
        self::assertEqualsCanonicalizing(array_map(static fn (string $page): string => $page.'.md', $pages), $links[1]);

        $full = (string) file_get_contents(self::$target.'/llms-full.txt');
        foreach ($links[1] as $file) {
            $markdown = (string) file_get_contents(self::$target.'/'.$file);
            self::assertStringContainsString($markdown, $full, $file);
            self::assertStringNotContainsString('```demo', $markdown, $file);
            self::assertStringNotContainsString('](../letterpress', $markdown, $file);
        }
    }

    public function testOnlyABuiltSiteIsCleaned(): void
    {
        file_put_contents(self::$target.'/components/Old.html', 'of a removed page');
        (new SiteBuilder(\dirname(__DIR__), new TwigEngine(), self::REPOSITORY))->build(self::$target);
        self::assertFileDoesNotExist(self::$target.'/components/Old.html');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('is not a site built before');
        (new SiteBuilder(\dirname(__DIR__), new TwigEngine()))->build(\dirname(__DIR__));
    }
}
