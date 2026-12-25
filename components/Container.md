# Container

The centered column of the email. One in the `Body`, everything inside it.

```demo
<Style>
    .letter { gap: 16px; padding: 32px; background-color: var(--color-background); border-radius: 16px; }
    @media (max-width: 600px) { .letter { padding: 16px !important; } }
</Style>
<Container width="440" class="letter">
    <Heading h2>Your order has shipped</Heading>
    <Text>It will be with you on Thursday.</Text>
</Container>
```

It is a [box](../components.md#css-of-the-boxes): `padding`, `gap`, `background-color`, `border`… are in its class.

| Prop | Default | |
|---|---|---|
| `width` | 600 | px; the default is `--container-email` of the theme |

- The width is a prop, not CSS: Outlook needs it. A `max-width` does not change it.
- On phones the container is as wide as the screen.
