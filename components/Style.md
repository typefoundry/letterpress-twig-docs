# Style

The CSS of one email: a file, or the rules themselves. For all the emails, use the [theme](../index.md#theme).

```twig
<Head>
    <Style href="emails/css/welcome.css" />
    <Style>
        .note { padding: 16px; }
    </Style>
</Head>
```

Write classes as for a web page and put them on the components:

```demo
<Style>
    .note { padding: 16px 20px; background-color: #fef3c7; color: #78350f; border-radius: 8px; }
    .note-title { font-weight: 700; }
    @media (max-width: 600px) { .note { padding: 12px !important; } }
    @media (prefers-color-scheme: dark) { .note { background-color: #451a03; color: #fde68a; } }
</Style>
<Section class="note">
    <Text class="note-title">Delivery is late</Text>
    <Text>Your parcel will arrive one day later.</Text>
</Section>
```

What each declaration does: [CSS of the Boxes](../components.md#css-of-the-boxes).

| Prop | |
|---|---|
| `href` | a CSS file, found as the templates are: `emails/css/welcome.css`, `@emails/css/welcome.css` |

- Put it in `<Head>`: after a box, its padding and widths are not counted.
- Its rules win over the theme, Tailwind wins over them.
