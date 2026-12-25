# Row

[Column](Column.md)s side by side on the desktop, one under another on phones.

```demo
<Style>
    .plans { gap: 12px; padding: 20px; background-color: var(--color-background); border-radius: 8px; text-align: center; }
    .plan-best { background-color: var(--color-primary); color: var(--color-on-primary); }
</Style>
<Row class="plans">
    <Column><Text>Basic</Text><Heading h3>0 ₽</Heading></Column>
    <Column class="plan-best"><Text>Pro</Text><Heading h3>990 ₽</Heading></Column>
    <Column><Text>Team</Text><Heading h3>2 990 ₽</Heading></Column>
</Row>
```

- `gap` of the row is the space between the columns.
- The rest of its class (`padding`, `background-color`, `border`…) is the [box](../components.md#css-of-the-boxes) of
  **each** column. The class of a column changes what it gives.
- One background behind all the columns: put the row into a [Section](Section.md).

| Flag | |
|---|---|
| `reverse` | from right to left, on phones in the order of the template |
| `nostack` | side by side on phones too |
| `noequal` | each column as tall as its content |
| `divider` | a line between the columns, hidden on phones |

## Widths and Lines

The columns are equal. A `width` changes one, `.name .Column` all of them. The columns that do not fit start a new line:

```demo
<Style>
    .catalog { gap: 24px 16px; }
    .catalog .Column { width: 33.333%; gap: 4px; }
    .muted { color: var(--color-muted); }
    @media (max-width: 600px) { .catalog .Column { width: 50% !important; } }
</Style>
<Row class="catalog">
    {% for name, price in {'Linen shirt': '2 490 ₽', 'Wool scarf': '1 890 ₽', 'Canvas bag': '990 ₽', 'Leather belt': '1 590 ₽', 'Cotton socks': '390 ₽', 'Knit beanie': '790 ₽'} %}
        <Column>
            <Img src="https://placehold.co/320x320/png?text={{ loop.index }}" alt="{{ name }}" />
            <Text>{{ name }}</Text>
            <Text class="muted">{{ price }}</Text>
        </Column>
    {% endfor %}
</Row>
```

Three in a line on the desktop, two on phones. `gap: 24px 16px` is between the lines, then between the columns.

## Side by Side on Phones: `nostack`

An icon and a text, an avatar and a name. A width in px stays px, the column without one takes the rest:

```demo
<Style>
    .points { gap: 8px; }
    .mark { width: 24px; font-weight: 700; color: var(--color-success); }
</Style>
<Section class="points">
    {% for point in ['Free delivery from 3 000 ₽', 'Returns in 30 days', 'Pay on delivery'] %}
        <Row nostack>
            <Column class="mark"><Text>✓</Text></Column>
            <Column><Text>{{ point }}</Text></Column>
        </Row>
    {% endfor %}
</Section>
```

## A Zigzag: `reverse`

The image changes sides on the desktop and is always above its text on phones:

```demo
<Style>
    .features { gap: 24px; }
    .feature { gap: 24px; vertical-align: middle; }
</Style>
<Section class="features">
    {% for title in ['Sewn by hand', 'Made to measure'] %}
        <Row class="feature" :reverse="loop.index is even">
            <Column><Img src="https://placehold.co/560x320/png?text={{ loop.index }}" alt="" /></Column>
            <Column><Heading h3>{{ title }}</Heading></Column>
        </Row>
    {% endfor %}
</Section>
```

## Buttons and Links in a Line

Buttons are columns with a `width` in px:

```demo
<Style>
    .actions { gap: 12px; }
    .actions .Column { width: 180px; }
    .ghost { padding: 12px 24px; background-color: var(--color-background); color: var(--color-text); border-radius: 6px; }
</Style>
<Row class="actions">
    <Column><Button href="https://example.com/pay">Pay the order</Button></Column>
    <Column><Button href="https://example.com/cart" class="ghost">Edit the cart</Button></Column>
</Row>
```

Icons are the same with `nostack`. Links need no row, they are words of a [Text](Text.md).

## Good to Know

- The columns of a line are of the same height, unless the row is `noequal` or a column has a `width` on phones.
- `noequal` columns also stack in the clients without `@media`: the Gmail app with a non-Google account, old Android.
- `columns="4"` keeps each column a quarter of the row, even when there are fewer.
- The `gap` of a row is the same on phones.
