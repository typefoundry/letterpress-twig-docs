# Background

An image under the content, in Outlook too, where a CSS `background-image` is not shown.

```demo
<Style>
    .hero { gap: 16px; padding: 56px 40px; background-color: #2b1a10; color: #ffffff; border-radius: 12px; text-align: center; }
    .hero-cta { padding: 12px 28px; background-color: #ffffff; color: #1c1410; border-radius: 999px; }
    @media (max-width: 600px) { .hero { padding: 40px 20px !important; } }
</Style>
<Background image="https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=1200&h=600&fit=crop&q=70" class="hero">
    <Heading>The autumn roast is here</Heading>
    <Text>Ethiopia, Colombia and a dark blend for the cold mornings.</Text>
    <Button href="https://example.com/coffee" class="hero-cta">Order a bag</Button>
</Background>
```

**Always give a `background-color`** close to the image: it is what the reader sees with images off, and the text must
stay readable on it.

| Prop | Default | |
|---|---|---|
| `image` | required | an absolute URL; 1200px wide is sharp on any screen |
| `size` | `cover` | `cover`, `contain`, `auto` |
| `position` | `center` | as in CSS: `top`, `right 16px center`; Outlook ignores it |
| `repeat` | `false` | a pattern |

The rest is the class of a [box](../components.md#css-of-the-boxes). The block is as tall as its content; `height` is its
minimum:

```demo
<Style>
    .banner { gap: 16px; height: 300px; padding: 40px; background-color: #2f5d62; color: #ffffff; border-radius: 12px; text-align: center; vertical-align: middle; }
    @media (max-width: 600px) { .banner { height: 220px !important; padding: 24px !important; } }
</Style>
<Background image="https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?w=1200&h=600&fit=crop&q=70" class="banner">
    <Heading h2>Gear for the first frosts</Heading>
    <Button href="https://example.com/hiking">See the collection</Button>
</Background>
```

- In Outlook the `height` is exact: the content must fit in it.
- The new Outlook for Windows shows the image in the e-mail it receives, but drops it when the e-mail is forwarded: the
  `background-color` is left. An image that must survive is an [Img](Img.md), with the text under it.
- A busy photo: put the text on a [Section](Section.md) with a background, inside.
- Without content, `<Background image="…" class="stripe" />` is a stripe as tall as its `height`.
