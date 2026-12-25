# Heading

A heading, `h1` to `h6`, with the sizes of the theme and no margins.

```demo
<Style>
    .titles { gap: 8px; }
    .accent { color: var(--color-primary); }
    .big { font-size: 36px; line-height: 40px; }
    @media (max-width: 600px) { .big { font-size: 24px !important; line-height: 32px !important; } }
</Style>
<Section class="titles">
    <Heading class="big">Your order is on its way</Heading>
    <Heading h2 class="accent">Order #10482</Heading>
    <Heading h3>Delivery in 3–5 days</Heading>
</Section>
```

| Prop | Default | |
|---|---|---|
| `h1`…`h6` | `h1` | the level |
| `level` | | a computed level: `:level="depth + 1"` |

- The sizes of all the headings are in the [theme](../index.md#theme): `--text-h1`, `--text-h1--mobile`.
- Change `font-size` and `line-height` together.
- Without a `color`, a heading takes the one of the box around it.
