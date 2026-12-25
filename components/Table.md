# Table

A table of data: an order, a price list, a schedule. For a layout, use a [Row](Row.md).

```demo
<Table
    :head="['Item', 'Qty', 'Price']"
    :rows="[['Sneakers', 1, '7 990 ₽'], ['Socks', 3, '897 ₽']]"
    :foot="[['Total', '', '8 887 ₽']]"
    :align="['left', 'center', 'right']"
    cards
/>
```

Switch to the phone width: with `cards`, each row is a card.

| Prop | Default | |
|---|---|---|
| `head` | | the names of the columns |
| `rows` | | a list of cells for each row; escaped |
| `foot` | | the totals, in bold |
| `align` | `left` | of all the columns, or a list |
| `widths` | | a list: `['50%', '']` |
| `caption` | | a line above |
| `cards` | `false` | a card for each row on phones; needs `head` |
| `striped` | `false` | a background under every other row |
| `bordered` | `false` | a border around and between the columns |
| `nolines` | lines | no lines between the rows |

## The Look

Style the cells through the class of the table:

```demo
<Style>
    .compact td, .compact th { padding: 6px 8px; font-size: 14px !important; line-height: 20px !important; }
    .compact th { background-color: var(--color-primary); color: var(--color-on-primary); }
</Style>
<Table class="compact" :head="['Day', 'Time']" :rows="[['Mon–Fri', '9:00–21:00'], ['Sat', '10:00–18:00']]" striped />
```

A size needs `!important`: each cell has the size of the theme.

## HTML in the Cells

Write the rows yourself. They are plain HTML, `align` and the lines do not apply:

```demo
<Style>
    .cell { padding: 8px 12px; }
</Style>
<Table bordered>
    <tr>
        <td class="cell">Sneakers <b>−30%</b></td>
        <td class="cell">7 990 ₽</td>
    </tr>
</Table>
```
