# Section

A block of the email: a card, a band of color, a footer. Sections go one into another.

```demo
<Style>
    .order { gap: 12px; padding: 24px; background-color: var(--color-background); border: 1px solid var(--color-border); border-radius: 12px; }
    .muted { color: var(--color-muted); }
    @media (max-width: 600px) { .order { padding: 16px !important; } }
</Style>
<Section class="order">
    <Heading h3>Order #10482</Heading>
    <Text class="muted">Arrives on Thursday, 14 November.</Text>
    <Button href="https://example.com/orders/10482">See the order</Button>
</Section>
```

It is a [box](../components.md#css-of-the-boxes): the whole look is its class. No props.

## Height

An empty section with a `height` is a space of its own, when one gap must differ from the others:

```demo
<Style>
    .shipped { gap: 8px; }
    .pause { height: 24px; }
</Style>
<Section class="shipped">
    <Text>Your order has shipped.</Text>
    <Text>The courier will call you an hour before.</Text>
    <Section class="pause" />
    <Button href="https://example.com/track">Track it</Button>
</Section>
```

With content, `height` is the minimum.
