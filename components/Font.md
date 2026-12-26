# Font

A web font for one email, inside `<Head>`, one tag per weight. For all the emails, use the `@font-face` of the
[theme](../index.md#theme).

```twig
<Head>
    <Font family="Lora" fallback="Georgia, serif" url="https://example.com/lora-400.woff2" />
    <Font family="Lora" fallback="Georgia, serif" url="https://example.com/lora-700.woff2" weight="700" />
</Head>
```

The whole email takes the font. For a part of it, set `font-family` in a class.

| Prop | Default | |
|---|---|---|
| `family` | required | the name |
| `fallback` | `Arial, sans-serif` | the fonts after it |
| `url` | | the file; without it, a system font |
| `format` | `woff2` | `woff2`, `woff`, `truetype` |
| `weight` | `400` | the weight of the file, `100 900` for a variable font |
| `font-style` | `normal` | `italic` for an italic file |

Web fonts work in Apple Mail, iOS and some Android clients. The others show the `fallback`, so choose one that looks
close.
