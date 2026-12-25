# Html

The root of the email. What is of the whole email is on it: the language, the theme, the template engine.

```twig
<Html lang="en" theme="promo">
    <Body class="page">
        <Preview>−30% on coats</Preview>
        <Container class="sheet">…</Container>
    </Body>
</Html>
```

| Prop | Default | |
|---|---|---|
| `lang` | `en` | the language, for screen readers |
| `dir` | `ltr` | `rtl` for Arabic and Hebrew |
| `theme` | the default one | the [theme](../index.md#theme) of the email |
| `syntax` | none | the template engine of the mail service: [Substitutions](../index.md#substitutions) |
| `utm` | | UTM parameters of the links: `:utm="{utm_campaign: 'sale'}"`; an empty value removes one |
| `title` | the subject | the `<title>`, when there is no [Head](Head.md) |
