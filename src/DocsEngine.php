<?php

namespace Typefoundry\LetterpressTwigDocs;

use Typefoundry\Letterpress\RenderedEmail;

/**
 * The template engine of a documentation: how its ```demo examples are rendered and shown.
 */
interface DocsEngine
{
    public function render(string $template, string $name): RenderedEmail;

    /**
     * The code of an example, a tab each; the first one is open. One alone has no tabs, its label only.
     *
     * @return non-empty-array<string, array{label: string, tooltip: string, code: string}>
     */
    public function tabs(string $source): array;

    /**
     * Of the examples, for the highlighting: a key of CodeHighlighter::LABELS.
     */
    public function language(): string;
}
