# Head

The place of [Style](Style.md), [Font](Font.md) and [Meta](Meta.md). Without them, leave it out: `<Html>` adds the same
`<head>` itself.

```twig
<Html>
    <Head>
        <Style href="emails/css/welcome.css" />
        <Meta name="x-campaign" content="welcome" />
    </Head>
    <Body>…</Body>
</Html>
```

The `charset`, `viewport`, dark mode and Outlook tags are written for you.

| Prop | Default | |
|---|---|---|
| `title` | the subject | the `<title>` |

- `<Head>` goes before `<Body>`.
- No `<link rel="stylesheet">` or CSS `@import` from the web: Gmail and Outlook drop them.
