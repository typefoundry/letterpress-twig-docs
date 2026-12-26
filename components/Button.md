# Button

A link that looks like a button in every mail client.

```demo
<Style>
    .buttons { gap: 12px; }
    .cta { padding: 14px 28px; background-color: #15803d; color: #ffffff; border-radius: 999px; font-weight: 600; }
    .center { text-align: center; }
</Style>
<Section class="buttons">
    <Button href="https://example.com/order">View the order</Button>
    <Button href="https://example.com/sale" class="cta center">Shop the sale</Button>
    <Button href="https://example.com/pay" width="full">Pay 7 990 ₽</Button>
</Section>
```

| Prop | Default | |
|---|---|---|
| `href` | | the address |
| `width` | by the text | px, or `full` for the whole width |
| `bulletproof` | `false` | rounded and clickable as a whole in Outlook for Windows |
| `target` | `_blank` | a new tab |

It is a [box](../components.md#css-of-the-boxes):

- without a class, it takes the `primary` color, the padding and the radius of the theme;
- `text-align` is its place in the box around it, by default the alignment of that box;
- `font-weight`, `letter-spacing` and other text styles go to the link;
- `.Button { … }` in the theme is the look of every button.

With a `width` the text stays on one line when the e-mail is forwarded in the new Outlook too, if it fits. The exception
is a class with a `padding` of its own for phones (in `@media`): there the forwarded text may go to a second line.

`bulletproof` for all of them: `components: { Button: { bulletproof: true } }` in the
[theme](../components.md#advanced-defaults-and-variants). Give a long text a `width` then: in Outlook the size is fixed.
