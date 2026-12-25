# Column

A column of a [Row](Row.md). It is a [box](../components.md#css-of-the-boxes): the whole look is its class. No props.

```demo
<Style>
    .thumb { width: 80px; }
    .info { gap: 4px; vertical-align: middle; }
    .muted { color: var(--color-muted); }
    @media (max-width: 600px) {
        .thumb { width: 25% !important; }
        .info { width: 75% !important; }
    }
</Style>
<Row>
    <Column class="thumb"><Img src="https://placehold.co/64x64/png" width="64" height="64" alt="" /></Column>
    <Column class="info">
        <Text><strong>Linen shirt</strong>, size M</Text>
        <Text class="muted">2 490 ₽</Text>
    </Column>
</Row>
```

| CSS | |
|---|---|
| `width` | `%` or px; without one, an equal share of what the others leave |
| `width` on phones | `100%` by default: one under another |
| `margin-left` | empty room on the left, on the desktop only |
| `gap` | between the blocks inside; the gap of a box around the row does not reach here |

The columns that share a look take it from the class of the [row](Row.md).
