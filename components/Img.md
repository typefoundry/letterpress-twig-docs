# Img

An image. Without a `width` it fills the box it is in, and shrinks on phones.

```demo
<Style>
    .pair { gap: 16px; }
    .round { border-radius: 12px; }
</Style>
<Row class="pair">
    <Column><Img src="https://picsum.photos/seed/left/600/400" alt="A jacket" class="round" /></Column>
    <Column><Img src="https://picsum.photos/seed/right/600/400" alt="Boots" class="round" /></Column>
</Row>
```

| Prop | Default | |
|---|---|---|
| `src` | | an absolute URL |
| `alt` | | the text when images are off; `""` for a decorative image |
| `width`, `height` | the box around | px, or `width="100%"` |
| `fluid` | `false` | with a `width`: the full width of a phone |
| `dark:src` | | the image in the dark mode |
| `href` | | makes it a link |
| `target` | `_blank` | of the link |

A logo, centered, with a version for the dark mode:

```demo
<Style>
    .logo-band { text-align: center; }
    .logo { margin: 0 auto; }
</Style>
<Section class="logo-band">
    <Img src="https://picsum.photos/seed/logo-dark/240/80" dark:src="https://picsum.photos/seed/logo-light/240/80" alt="Shop" width="120" height="40" href="https://example.com" class="logo" />
</Section>
```

- To center: `margin: 0 auto` on the image, and `text-align: center` on the box for Outlook.
- Gmail and Outlook for Windows always show `src`: make it readable on a dark background too.
- Rounded corners are square in Outlook for Windows.
