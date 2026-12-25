# Meta

A `<meta>` tag of your own, inside `<Head>`. The attributes are written as they are.

```twig
<Head>
    <Meta name="robots" content="noindex" />
    <Meta property="og:title" content="Autumn sale: −30% on coats" />
</Head>
```

`robots` and `og:` count for the web version of the email. [Head](Head.md) already writes `charset`, `viewport` and
`color-scheme`.
