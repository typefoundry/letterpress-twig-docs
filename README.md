# Letterpress: the Documentation

- [Guide](index.md): from the installation to sending
- [Components](components.md): every tag, and the CSS it reads
- [Examples for Symfony](examples/symfony); without a framework: [letterpress-twig](../letterpress-twig/examples)

| Package | |
|---|---|
| `typefoundry/letterpress` | the core: the components, the CSS, the checks |
| `typefoundry/letterpress-twig` | Twig, without a framework |
| `typefoundry/letterpress-bundle` | Symfony: builds and sends the emails, in production too |
| `typefoundry/letterpress-dev-bundle` | Symfony, dev only: the preview, the profiler panel, the commands |

Laravel and Blade have a documentation of their own, `typefoundry/letterpress-blade-docs`.

## The site

The same Markdown as HTML, with the ```` ```demo ```` blocks rendered as emails:

```bash
composer install
composer build      # dist/, open dist/index.html
composer test       # the examples have no warnings, no link is broken
```

`dist/` is static files with relative links: put it on any hosting, in any directory. The CI builds it for each push, the
artifact `site`, and publishes `main` on GitHub Pages. `php bin/build <directory> --repository=<URL on GitHub>` links the files of the repository.

On a wide screen the text and the previews are on the left, the code is on the right. The paragraph right before a code
introduces it and is beside it; the text after a code is about it, up to the next heading or the next such paragraph.

The Markdown is the source: do not edit `dist/`.
