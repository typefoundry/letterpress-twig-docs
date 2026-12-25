# Anchor

A link in the `link` color of the theme. It opens in a new tab.

```demo
<Style>
    .footer { text-align: center; }
    .quiet { color: var(--color-muted); text-decoration: underline; }
</Style>
<Text>Track your parcel <Anchor href="https://example.com/track">on the site</Anchor>.</Text>
<Text size="sm" class="footer">
    <Anchor href="https://example.com/help" class="quiet">Help</Anchor> &nbsp;·&nbsp;
    <Anchor href="https://example.com/privacy" class="quiet">Privacy</Anchor>
</Text>
```

| Prop | Default | |
|---|---|---|
| `href` | | the address |
| `target` | `_blank` | a new tab |

- A link does **not** take the color of the box around it. On a colored section, give it a class with a `color`.
- There is no underline by default: `text-decoration: underline` adds it.
