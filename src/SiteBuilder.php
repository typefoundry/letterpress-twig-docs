<?php

namespace Typefoundry\LetterpressTwigDocs;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Typefoundry\Letterpress\Highlight\CodeHighlighter;

/**
 * The documentation as a static site: the pages of the Markdown (index.md, components.md, components/<Name>.md), the
 * ```demo examples rendered as e-mails; for the AI agents, the Markdown itself, llms.txt and llms-full.txt. All links are relative: the site works in any directory of any host, and
 * opened from the disk.
 */
final class SiteBuilder
{
    /** The pages of the guide: <page>.md */
    private const GUIDE = [
        'index' => ['title' => 'Guide', 'description' => 'Install, e-mails, themes, preview', 'icon' => 'book'],
        'components' => ['title' => 'Components', 'description' => 'Each component: usage, classes, props', 'icon' => 'components'],
    ];

    /** The pages of the components, components/<Name>.md, in the groups of the sidebar */
    public const COMPONENT_GROUPS = [
        'Document' => ['Html', 'Head', 'Body', 'Preview', 'Font', 'Style', 'Meta'],
        'Layout' => ['Container', 'Section', 'Row', 'Column', 'Background', 'Hr'],
        'Content' => ['Heading', 'Text', 'Anchor', 'Button', 'Img', 'Table', 'Markdown', 'Code', 'Raw'],
        'Visibility' => ['MobileOnly', 'DesktopOnly', 'DarkOnly', 'LightOnly', 'Mso', 'NotMso', 'Hidden'],
        'Template engines' => ['Substitution'],
    ];

    /** The page of a component: components/<Name> */
    private const COMPONENT_PAGE = 'components/';

    /** In the directory of a built site: only such a one is cleaned before the next build */
    private const MARKER = '.letterpress-docs';

    private Environment $twig;

    /**
     * @param string      $source     the directory of the Markdown
     * @param string|null $repository the URL of the repository on GitHub, for the links to its files
     * @param string      $for        whom it is for, "Laravel and Blade": in the header and in the titles
     */
    public function __construct(
        private readonly string $source,
        private readonly DocsEngine $engine,
        private readonly ?string $repository = null,
        private readonly string $for = '',
    ) {
        $this->twig = new Environment(new FilesystemLoader(\dirname(__DIR__).'/templates'), ['strict_variables' => true]);
    }

    /**
     * Writes the site.
     *
     * @return list<string> the files, relative to the target
     */
    public function build(string $target): array
    {
        $this->clean($target);

        $files = [self::MARKER => ''];
        foreach (glob(\dirname(__DIR__).'/assets/*') ?: [] as $asset) {
            $files['assets/'.basename($asset)] = (string) file_get_contents($asset);
        }
        // The browsers take the new files after a deploy, not the cached ones
        $version = substr(md5(implode('', $files)), 0, 8);
        foreach ($this->pages() as $page) {
            $markdown = $this->markdown($page);
            $files[$page.'.html'] = $this->page($page, $markdown, $version);
            $files[$page.'.md'] = $this->plainMarkdown($markdown);
            foreach (self::demos($markdown) as $index => $source) {
                $files[self::demoFile($page, $index)] = $this->demo($source, $page.' #'.$index);
            }
        }

        $files['llms.txt'] = $this->llms();
        $files['llms-full.txt'] = implode("\n", array_map(static fn (string $page): string => $files[$page.'.md'], $this->pages()));

        foreach ($files as $file => $content) {
            $path = $target.'/'.$file;
            if (!is_dir(\dirname($path)) && !mkdir(\dirname($path), 0o777, true) && !is_dir(\dirname($path))) {
                throw new \RuntimeException(\sprintf('Cannot create "%s".', \dirname($path)));
            }
            if (false === file_put_contents($path, $content)) {
                throw new \RuntimeException(\sprintf('Cannot write "%s".', $path));
            }
        }

        return array_keys($files);
    }

    /**
     * The pages without an extension: index, components, components/Html….
     *
     * @return list<string>
     */
    public function pages(): array
    {
        return [...array_keys(self::GUIDE), ...array_map(static fn (string $name): string => self::COMPONENT_PAGE.$name, array_merge(...array_values(self::COMPONENT_GROUPS)))];
    }

    public function markdown(string $page): string
    {
        $file = $this->source.'/'.$page.'.md';

        return is_file($file) ? (string) file_get_contents($file) : throw new \RuntimeException(\sprintf('No "%s": each built-in component has its page.', $file));
    }

    /**
     * The index of the documentation for the AI agents, see llmstxt.org: each page as Markdown.
     */
    private function llms(): string
    {
        // GitHub Pages of the repository; without it the links are relative, as in the pages
        $site = null !== $this->repository && 1 === preg_match('~^https://github\.com/([^/]+)/([^/]+)$~', $this->repository, $match) ? 'https://'.strtolower($match[1]).'.github.io/'.$match[2].'/' : '';
        $about = fn (string $page): string => self::description(self::markdownHtml($this->markdown($page)));

        $text = '# Letterpress'.('' !== $this->for ? ' for '.$this->for : '')."\n\n> ".$about('index')."\n\n## Guide\n\n";
        foreach (self::GUIDE as $page => $meta) {
            $text .= \sprintf("- [%s](%s%s.md): %s\n", $meta['title'], $site, $page, $meta['description']);
        }
        $text .= \sprintf("- [All the pages in one file](%sllms-full.txt)\n", $site);
        foreach (self::COMPONENT_GROUPS as $group => $names) {
            $text .= "\n## Components: $group\n\n";
            foreach ($names as $name) {
                $text .= \sprintf("- [%s](%s%s.md): %s\n", $name, $site, self::COMPONENT_PAGE.$name, $about(self::COMPONENT_PAGE.$name));
            }
        }

        return $text;
    }

    /**
     * A page for the AI agents: a ```demo is a code as any other, the links to the files of the repositories lead to GitHub.
     */
    private function plainMarkdown(string $markdown): string
    {
        $markdown = (string) preg_replace('/^```demo$/m', '```'.$this->engine->language(), $markdown);
        if (null === $this->repository) {
            return $markdown;
        }

        return (string) preg_replace(
            ['~\]\(\.\./(letterpress-[a-z-]+)/([^)]+)\)~', '~\]\((examples/[^)]+)\)~'],
            [']('.\dirname($this->repository).'/$1/tree/HEAD/$2)', ']('.$this->repository.'/tree/HEAD/$1)'],
            $markdown,
        );
    }

    private function clean(string $target): void
    {
        if (!is_dir($target) || [] === array_diff(scandir($target) ?: [], ['.', '..'])) {
            return;
        }
        if (!is_file($target.'/'.self::MARKER)) {
            throw new \RuntimeException(\sprintf('"%s" is not empty and is not a site built before: choose another directory.', $target));
        }
        foreach (['*.html', '*.md', 'llms*.txt', 'components/*.html', 'components/*.md', 'demo/*.html', 'demo/components/*.html', 'assets/*'] as $pattern) {
            array_map(unlink(...), glob($target.'/'.$pattern) ?: []);
        }
    }

    private function page(string $page, string $markdown, string $version): string
    {
        $component = str_starts_with($page, self::COMPONENT_PAGE) ? substr($page, \strlen(self::COMPONENT_PAGE)) : null;
        // "# Button" is the title of the page, not a heading of the text
        $html = $this->documentationHtml(null !== $component ? (string) preg_replace('/\A#\s+[^\n]*\n+/', '', $markdown) : $markdown, $page);
        $outline = self::outline($html);

        $guide = [];
        foreach (self::GUIDE as $name => $meta) {
            $guide[] = [...$meta, 'url' => self::url($page, $name), 'active' => $name === $page || (null !== $component && 'components' === $name)];
        }
        $groups = [];
        foreach (self::COMPONENT_GROUPS as $group => $names) {
            $groups[] = ['title' => $group, 'components' => array_map(static fn (string $name): array => [
                'title' => $name,
                'url' => self::url($page, self::COMPONENT_PAGE.$name),
                'active' => $name === $component,
                'outline' => $name === $component ? $outline : [],
            ], $names)];
        }

        $components = array_merge(...array_values(self::COMPONENT_GROUPS));
        $position = array_search($component, $components, true);
        $link = static fn (?string $name): ?array => null !== $name ? ['title' => $name, 'url' => self::url($page, self::COMPONENT_PAGE.$name)] : null;

        return $this->twig->render('page.html.twig', [
            'for' => $this->for,
            'title' => $component ?? self::GUIDE[$page]['title'],
            'description' => self::description($html),
            'html' => $html,
            'outline' => $outline,
            'pages' => $guide,
            'groups' => $groups,
            'component' => $component,
            'group' => self::groupOf($component),
            'previous' => \is_int($position) ? $link($components[$position - 1] ?? null) : null,
            'next' => \is_int($position) ? $link($components[$position + 1] ?? null) : null,
            'root' => self::root($page),
            'markdownUrl' => self::root($page).$page.'.md',
            'home' => self::url($page, 'index'),
            'componentsUrl' => self::url($page, 'components'),
            'repository' => $this->repository,
            'version' => $version,
        ]);
    }

    private static function groupOf(?string $component): ?string
    {
        foreach (self::COMPONENT_GROUPS as $group => $names) {
            if (\in_array($component, $names, true)) {
                return $group;
            }
        }

        return null;
    }

    /**
     * The first paragraph, for the search engines and the links in a chat.
     */
    private static function description(string $html): string
    {
        preg_match('#<p>(.*?)</p>#s', $html, $match);

        return trim((string) preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($match[1] ?? ''), \ENT_QUOTES | \ENT_HTML5)));
    }

    /**
     * The way from a page to the directory of the site: "" or "../".
     */
    private static function root(string $page): string
    {
        return str_repeat('../', substr_count($page, '/'));
    }

    private static function url(string $from, string $page): string
    {
        return self::root($from).$page.'.html';
    }

    private static function demoFile(string $page, int $index): string
    {
        return 'demo/'.$page.'-'.$index.'.html';
    }

    private function demo(string $source, string $name): string
    {
        return $this->engine->render(self::demoTemplate($source), $name)->html;
    }

    /**
     * The outline of a page: the h2, each with its h3.
     *
     * @return list<array{id: string, title: string, children: list<array{id: string, title: string}>}>
     */
    private static function outline(string $html): array
    {
        preg_match_all('#<h([23]) id="([^"]+)"[^>]*>(.*?)</h\\1>#s', $html, $matches, \PREG_SET_ORDER);
        $outline = [];
        foreach ($matches as [, $level, $id, $title]) {
            // Without the "#" link of the heading
            $title = trim(html_entity_decode(strip_tags((string) preg_replace('#<a [^>]*class="anchor"[^>]*>.*?</a>#s', '', $title))));
            if ('2' === $level) {
                $outline[] = ['id' => $id, 'title' => $title, 'children' => []];
            } elseif ([] !== $outline) {
                $outline[\count($outline) - 1]['children'][] = ['id' => $id, 'title' => $title];
            }
        }

        return $outline;
    }

    /**
     * A ```demo snippet as an e-mail: in the frame of the docs, its <Style> in the <Head>, as an e-mail has it (its
     * media rules are written there, before the body).
     */
    public static function demoTemplate(string $source): string
    {
        $styles = '';
        $source = (string) preg_replace_callback('#<(?:twig:)?Style\b[^>]*?(?:/>|>.*?</(?:twig:)?Style>)\s*#s', static function (array $match) use (&$styles): string {
            $styles .= $match[0];

            return '';
        }, $source);

        // The frame of a demo: a class too, the look is CSS
        $frame = '<Style>.lp-demo { padding: 24px; background-color: var(--color-surface); } @media (max-width: 600px) { .lp-demo { padding: 16px !important; } }</Style>';

        return '<Html lang="en"><Head title="Demo">'.$frame.$styles.'</Head><Body><Container class="lp-demo">'.$source.'</Container></Body></Html>';
    }

    /**
     * The ```demo snippets of a page, in their order.
     *
     * @return list<string>
     */
    public static function demos(string $markdown): array
    {
        preg_match_all('/^```demo\n(.*?)\n```$/ms', $markdown, $matches);

        return $matches[1];
    }

    /**
     * Markdown → HTML with the ids of the headings, as GitHub: the base of the pages and of their outline.
     */
    private static function markdownHtml(string $markdown): string
    {
        $environment = new \League\CommonMark\Environment\Environment([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'heading_permalink' => ['html_class' => 'anchor', 'id_prefix' => '', 'fragment_prefix' => '', 'symbol' => '#', 'apply_id_to_heading' => true, 'insert' => 'after', 'title' => 'Link to this section'],
        ]);
        $environment->addExtension(new \League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension());
        $environment->addExtension(new \League\CommonMark\Extension\GithubFlavoredMarkdownExtension());
        $environment->addExtension(new \League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension());

        return (string) (new \League\CommonMark\MarkdownConverter($environment))->convert($markdown);
    }

    /**
     * Markdown → HTML: the headings get their ids (#тема), the links to the other pages lead to them, the links to
     * the files of the repository lead to it, or are plain text with the path in their title without its URL. The text
     * and the previews of the examples are on the left, the code on the right: columns().
     */
    private function documentationHtml(string $markdown, string $page): string
    {
        // The code waits outside of the text: <!--code-0-->, and <!--preview-0--> before the one of a ```demo
        $examples = [];
        $demo = 0;
        $html = (string) preg_replace_callback('#<pre><code(?: class="language-([\w-]+)")?>(.*?)</code></pre>#s', function (array $match) use (&$examples, &$demo, $page): string {
            $source = html_entity_decode($match[2], \ENT_QUOTES | \ENT_HTML5);
            $code = \sprintf('<!--code-%d-->', \count($examples));
            if ('demo' !== $match[1]) {
                $examples[$code] = self::codeBlock($source, strtolower($match[1]));

                return $code;
            }
            $source = rtrim($source, "\n");
            $preview = \sprintf('<!--preview-%d-->', $demo);
            $examples[$preview] = $this->previewCard($source, self::root($page).self::demoFile($page, $demo++));
            $examples[$code] = $this->sourceCard($source);

            return $preview.$code;
        }, self::markdownHtml($markdown));

        // A table of Markdown in a frame that scrolls on a narrow screen
        $html = str_replace(['<table>', '</table>'], ['<div class="table-frame"><table>', '</table></div>'], $html);

        $directory = str_contains($page, '/') ? \dirname($page).'/' : '';

        $html = (string) preg_replace_callback('#<a href="([^"]*)"([^>]*)>(.*?)</a>#s', function (array $match) use ($directory, $page): string {
            [$all, $href, $attributes, $text] = $match;
            if ('' === $href || str_starts_with($href, '#') || preg_match('#^[a-z][a-z0-9+.-]*:#i', $href)) {
                return $all;
            }
            // Of the directory of the page: Button.md of a component is components/Button.md, ../components.md is up
            $path = (string) preg_replace('#^\./#', '', $href);
            $path = '' !== $directory && str_starts_with($path, '../') ? substr($path, 3) : $directory.$path;
            // components.md#dark-mode, components/Button.md → the pages of the site
            if (1 === preg_match('~^([A-Za-z/]+)\.md(\#.*)?$~', $path, $target) && \in_array($target[1], $this->pages(), true)) {
                return \sprintf('<a href="%s"%s>%s</a>', self::url($page, $target[1]).($target[2] ?? ''), $attributes, $text);
            }
            if (null !== $this->repository && !str_starts_with($path, '../')) {
                return \sprintf('<a href="%s/blob/HEAD/%s"%s>%s</a>', htmlspecialchars($this->repository), $path, $attributes, $text);
            }

            return \sprintf('<span class="file-link" title="%s">%s</span>', htmlspecialchars(ltrim(str_replace('../', '', $href), './')), $text);
        }, $html);

        return strtr(self::columns(self::blocks($html)), $examples);
    }

    /**
     * The blocks of a page in steps: a text with its code beside it. A paragraph right before a code introduces it;
     * what is before that paragraph is still about the code above, as is all the text to the next heading after the
     * last code. A heading is over both columns. One under another on a narrow screen.
     *
     * @param list<string> $blocks
     */
    private static function columns(array $blocks): string
    {
        $html = '';
        $text = $code = [];
        // The text since the last code of the step: whose it is, the next block tells
        $after = [];
        foreach ($blocks as $block) {
            if (1 === preg_match('/^<h[1-6]\b/', $block)) {
                $html .= self::step([...$text, ...$after], $code).$block."\n";
                $text = $code = $after = [];
            } elseif (str_starts_with($block, '<!--code-')) {
                if ([] !== $after) {
                    // A preview goes with the paragraph over it
                    $own = [array_pop($after)];
                    if (str_starts_with($own[0], '<!--preview-') && str_starts_with(end($after) ?: '', '<p>')) {
                        array_unshift($own, array_pop($after));
                    }
                    $html .= self::step([...$text, ...$after], $code);
                    $text = $own;
                    $code = $after = [];
                }
                $code[] = $block;
            } elseif ([] !== $code) {
                $after[] = $block;
            } else {
                $text[] = $block;
            }
        }

        return $html.self::step([...$text, ...$after], $code);
    }

    /**
     * @param list<string> $text
     * @param list<string> $code
     */
    private static function step(array $text, array $code): string
    {
        if ([] !== $code) {
            return '<div class="step"><div class="step-text">'.implode("\n", $text).'</div><div class="step-code">'.implode("\n", $code)."</div></div>\n";
        }
        if ([] === $text) {
            return '';
        }
        $tables = \count(array_filter($text, static fn (string $block): bool => str_starts_with($block, '<div class="table-frame">')));

        return '<div class="step-plain'.($tables > 1 ? ' step-tables' : '').'">'.implode("\n", $text)."</div>\n";
    }

    /**
     * The elements and the comments of the top level: <p>…</p>, <ul>…</ul>, <!--code-0-->.
     *
     * @return list<string>
     */
    private static function blocks(string $html): array
    {
        $blocks = [];
        $depth = $start = 0;
        preg_match_all('#<!--.*?-->|<(/?)([a-z][a-z0-9]*)\b[^>]*>#', $html, $tags, \PREG_SET_ORDER | \PREG_OFFSET_CAPTURE);
        foreach ($tags as $tag) {
            [$source, $offset] = $tag[0];
            if (0 === $depth) {
                $start = $offset;
            }
            if (isset($tag[2]) && !\in_array($tag[2][0], ['br', 'hr', 'img', 'input'], true)) {
                $depth += '/' === $tag[1][0] ? -1 : 1;
            }
            if (0 === $depth) {
                $blocks[] = substr($html, $start, $offset + \strlen($source) - $start);
            }
        }

        return $blocks;
    }

    /**
     * A ```demo rendered in a frame. Inside the page, not by its URL: the height is read from it, a file:// has no
     * access to another one.
     */
    private function previewCard(string $source, string $url): string
    {
        return \sprintf(<<<'HTML'
            <div class="demo-card" data-demo-card>
                <div class="demo-bar">
                    <span class="demo-label">Preview</span>
                    <span class="spacer"></span>
                    <div class="segmented icons" role="group" aria-label="Width"><button type="button" data-demo-width="desktop" aria-pressed="true" data-tooltip="Desktop" aria-label="Desktop">%s</button><button type="button" data-demo-width="mobile" aria-pressed="false" data-tooltip="Mobile, 375 px" aria-label="Mobile">%s</button></div>
                    <a class="icon-button" href="%s" target="_blank" data-tooltip="Open alone" aria-label="Open alone">%s</a>
                </div>
                <div class="demo"><iframe srcdoc="%s" title="Example" loading="lazy" scrolling="no" data-demo></iframe></div>
            </div>
            HTML,
            self::svg('<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/>'),
            self::svg('<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>'),
            $url,
            self::svg('<path d="M14 4h6v6"/><path d="M20 4 10 14"/><path d="M18 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h5"/>'),
            htmlspecialchars($this->demo($source, $url)),
        );
    }

    /**
     * The code of a ```demo, a tab for each syntax of the engine.
     */
    private function sourceCard(string $source): string
    {
        $tabs = $this->engine->tabs($source);
        $language = $this->engine->language();
        $buttons = $codes = '';
        foreach ($tabs as $name => $tab) {
            $open = $name === array_key_first($tabs);
            $buttons .= \sprintf('<button type="button" data-syntax="%s" aria-pressed="%s" data-tooltip="%s">%s</button>', $name, $open ? 'true' : 'false', htmlspecialchars($tab['tooltip']), htmlspecialchars($tab['label']));
            $codes .= \sprintf('<pre%s%s><code class="language-%s">%s</code></pre>', \count($tabs) > 1 ? ' data-syntax-code="'.$name.'"' : '', $open ? '' : ' hidden', $language, CodeHighlighter::highlight($tab['code'], $language));
        }

        return \sprintf(
            '<div class="code-block" data-code-block><div class="code-head">%s<span class="spacer"></span>%s</div>%s</div>',
            \count($tabs) > 1 ? '<div class="segmented" role="group" aria-label="Syntax">'.$buttons.'</div>' : '<span class="code-lang">'.htmlspecialchars(reset($tabs)['label']).'</span>',
            self::copyButton(),
            $codes,
        );
    }

    /**
     * ```twig, ```php…: highlighted, with the language, the file of the first comment and a copy button.
     */
    private static function codeBlock(string $source, string $language): string
    {
        $code = rtrim($source, "\n");
        // {# templates/emails/welcome.html.twig #}, {{-- resources/views/x.blade.php --}}, # config/packages/x.yaml, // src/Email/X.php: the file
        $file = null;
        if (1 === preg_match('~\A(?|\{#\s*([\w./-]+\.\w+)\s*#\}|\{\{--\s*([\w./-]+\.\w+)\s*--\}\}|#\s*([\w./-]+\.\w+)|//\s*([\w./-]+\.\w+))[ \t]*\n~', $code, $first)) {
            $file = $first[1];
            $code = substr($code, \strlen($first[0]));
        }
        $label = CodeHighlighter::LABELS[$language] ?? ('' !== $language ? strtoupper($language) : 'Code');

        return \sprintf(
            '<div class="code-block" data-code-block><div class="code-head">%s<span class="code-lang">%s</span><span class="spacer"></span>%s</div><pre><code class="language-%s">%s</code></pre></div>',
            null !== $file ? '<span class="code-file">'.self::svg('<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>').htmlspecialchars($file).'</span>' : '',
            htmlspecialchars($label),
            self::copyButton(),
            htmlspecialchars('' !== $language ? $language : 'text'),
            CodeHighlighter::highlight($code, $language),
        );
    }

    private static function copyButton(): string
    {
        return '<button class="icon-button" type="button" data-code-copy data-tooltip="Copy" aria-label="Copy the code">'.self::svg('<rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/>').'</button>';
    }

    private static function svg(string $paths): string
    {
        return '<svg class="icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$paths.'</svg>';
    }
}
