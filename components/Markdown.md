# Markdown

Markdown in the look of your headings, texts and links. Requires `composer require league/commonmark`.

```demo
{% set name = 'Anna' %}
<Markdown>
    ### What's new

    Hi **{{ name }}**, here is what we shipped. [Read the notes](https://example.com/changelog).

    - Dark mode in the app
    - Faster search
</Markdown>
```

| Prop | |
|---|---|
| `text` | Markdown from your data: `:text="article.body"`. It is escaped, HTML in it stays text |

Tables and `~~strike~~` work, as on GitHub. So do Twig and substitutions between the tags.

Style what is inside through a class:

```demo
<Style>
    .article .lp-text { font-size: 15px; line-height: 24px; }
    .article .lp-heading { color: var(--color-primary); }
    .article .lp-link { text-decoration: underline; }
</Style>
<Markdown class="article">
    ### Size guide

    Measure your foot in the evening. [Open the table](https://example.com/sizes).
</Markdown>
```

Also `.lp-code-inline`, `.lp-code-block`, and the tags: `.article blockquote`, `.article ul`, `.article table`.
