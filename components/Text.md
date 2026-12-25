# Text

A paragraph, in the font, the size and the color of the theme.

```demo
<Style>
    .receipt { gap: 4px; padding: 20px; background-color: var(--color-background); border-radius: 8px; }
    .amount { font-size: 20px; line-height: 28px; font-weight: 700; }
    .muted { color: var(--color-muted); }
</Style>
<Section class="receipt">
    <Text size="sm">Order #10482</Text>
    <Text class="amount">7 990 ₽</Text>
    <Text size="sm" class="muted">Paid by card on 8 November.</Text>
</Section>
```

| Prop | |
|---|---|
| `size` | `xs` 12px, `sm` 14px, `lg` 18px, `xl` 20px, or your own `--text-<name>` of the [theme](../index.md#theme) |

- In a box with a `gap` a text has no margins. Elsewhere it has 16px above and below.
- Without a `color`, it takes the one of the box around it.
- Change `font-size` and `line-height` together. A class wins over `size`.
