# Body

The background around the email. It is a [box](../components.md#css-of-the-boxes): the look is its class.

```twig
<Body class="page">
    <Preview>Your order is on its way</Preview>
    <Container class="sheet">…</Container>
</Body>
```

```css
.page { padding: 40px 0; background-color: var(--color-background); color: var(--color-text); }
@media (max-width: 600px) { .page { padding: 0 !important; } }
```

- Without a class, the background is the `background` color of the theme.
- No props.
