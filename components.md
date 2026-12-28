# Components

A tag is the structure, a class is the look. The rules below are the same for every component; a page of a component
has only what is its own.

## All the Components

| Document | |
|---|---|
| [`<Html>`](components/Html.md) | the root: the theme, the language, the substitutions |
| [`<Head>`](components/Head.md) | optional, the place of `Style`, `Font` and `Meta` |
| [`<Style>`](components/Style.md) | the CSS of this email |
| [`<Font>`](components/Font.md) | a web font of this email |
| [`<Meta>`](components/Meta.md) | a `<meta>` tag of your own |
| [`<Body>`](components/Body.md) | the background around the email |
| [`<Preview>`](components/Preview.md) | the text next to the subject in the inbox |

| Layout | |
|---|---|
| [`<Container>`](components/Container.md) | the centered column, 600px |
| [`<Section>`](components/Section.md) | a block: a card, a band of color, a footer |
| [`<Row>`](components/Row.md) | columns, one under another on phones |
| [`<Column>`](components/Column.md) | a column of a `Row` |
| [`<Background>`](components/Background.md) | an image under the content |
| [`<Hr>`](components/Hr.md) | a divider |

| Content | |
|---|---|
| [`<Heading>`](components/Heading.md) | `<Heading h1>` to `<Heading h6>` |
| [`<Text>`](components/Text.md) | a paragraph |
| [`<Anchor>`](components/Anchor.md) | a link |
| [`<Button>`](components/Button.md) | a link that looks like a button |
| [`<Img>`](components/Img.md) | an image |
| [`<Table>`](components/Table.md) | a table of data |
| [`<Markdown>`](components/Markdown.md) | Markdown as components |
| [`<Code>`](components/Code.md) | code, in a line or a block |
| [`<Raw>`](components/Raw.md) | HTML kept as it is |
| [`<Substitution>`](components/Substitution.md) | a value the mail service fills in |

| Visibility | |
|---|---|
| [`<MobileOnly>`](components/MobileOnly.md), [`<DesktopOnly>`](components/DesktopOnly.md) | by the screen |
| [`<DarkOnly>`](components/DarkOnly.md), [`<LightOnly>`](components/LightOnly.md) | by the mode |
| [`<Mso>`](components/Mso.md), [`<NotMso>`](components/NotMso.md) | Outlook for Windows, or all the others |
| [`<Hidden>`](components/Hidden.md) | in the HTML, never shown |

A list is plain HTML: `<ul>`, `<ol>`, `<li>`.

## Structure

```
<Html>
  <Body>              the background around the email
    <Container>       the centered column
      <Section>       a block; sections go one into another
        <Row>         columns
          <Column>
```

## CSS of the Boxes

`Body`, `Container`, `Section`, `Column`, `Background`, `Button` and `Row` are **boxes**. Letterpress reads their CSS and
makes it work everywhere, Outlook included.

```demo
<Style>
    .step-card { gap: 8px; padding: 24px; background-color: var(--color-background); border: 1px solid var(--color-border); border-radius: 12px; }
    @media (max-width: 600px) { .step-card { padding: 16px !important; } }
</Style>
<Section class="step-card">
    <Heading h3>Step 1</Heading>
    <Text>Confirm your address.</Text>
</Section>
```

| CSS | On a box | On phones |
|---|---|---|
| `padding` | the padding, counted in the widths of the columns inside | yes |
| `gap` | the space between the blocks inside; in a `Row`, between the columns | yes, not of a `Row` |
| `background-color` | the background | — |
| `color` | the color of the `Text` and `Heading` inside | — |
| `border`, `border-radius` | the border and the corners; square in Outlook | — |
| `text-align` | the alignment of the content | yes |
| `vertical-align` | `top`, `middle`, `bottom` | — |
| `width` | of a `Column` or a `Row` | yes, not of a `Row` |
| `height` | of a `Section` or a `Background` | yes |

- "On phones" is the same declaration in `@media (max-width: 600px)`, with `!important`.
- Any other CSS is inlined as you write it. Not on a `Button`, whose text styles go to its link.
- On the other components (`Text`, `Img`…) a class is ordinary CSS.
- Units: `px`, `rem`, `em`, `%` for a padding, `calc()`. Not `vw`: Letterpress cannot count the columns with it.
- `:hover` works where the mail client has it: Apple Mail, some web mails.
- A `Row` gives its box to each of its columns.

A rule of the name of a box is the look of all of them: `.Button { border-radius: 999px; }`, `.hero .Button { … }`. A class
of a tag wins over it. The rule takes any CSS, as a class does: `.Button { font-size: 17px; }`, `.Section { box-shadow: … }`.
The rule of a `Row` is for each of its columns.

## Space Between Blocks

The space is the `gap` of the box around: Outlook ignores margins and keeps a gap.

- It is only between the blocks right inside the box. A column inside needs a `gap` of its own.
- A `Text` in a box with a gap has no margins. Outside, it has 16px above and below.
- One different space among equal ones is an empty section: `<Section class="pause" />` with `.pause { height: 16px; }`.

## Dark Mode

- **Theme colors**, `var(--color-surface)`, switch by themselves if the theme has [dark ones](index.md#theme).
- **Hex colors** stay. Give the dark one in `@media (prefers-color-scheme: dark)`:

```css
.tip { background-color: #eef2ff; color: #312e81; }
@media (prefers-color-scheme: dark) { .tip { background-color: #1e1b4b; color: #e0e7ff; } }
```

- **Another image**: `<Img dark:src="…">`. Another block: [DarkOnly](components/DarkOnly.md) and
  [LightOnly](components/LightOnly.md).

It works in Apple Mail, iOS, Outlook.com, Outlook for Mac and phones, Samsung Mail and Thunderbird. Gmail and Outlook for
Windows recolor the email on their own: keep the light design readable when inverted. `--color-scheme: light only` in the
theme stops the Gmail apps.

## Instead of Flex and Grid

| On a web page | Here |
|---|---|
| columns | `<Row>` with `<Column>` |
| a grid of 3 | `.cards .Column { width: 33.333%; }`: the columns that do not fit start a new line |
| 2 in a line on phones | `@media (max-width: 600px) { .cards .Column { width: 50% !important; } }` |
| links in a line | words of a `<Text>` |
| icons in a line | `<Row nostack>`, columns with a `width` in px |

## Flags

A flag is on by its name and off with `no` before it. By a condition: `<Row :reverse="loop.index is even">`.

| Flag | |
|---|---|
| `<Row reverse>` | the columns from right to left, on phones in the order of the template |
| `<Row nostack>` | side by side on phones too |
| `<Row noequal>` | each column as tall as its content |
| `<Row divider>` | a line between the columns |
| `<Table cards>` | on phones each row is a card |
| `<Table striped>`, `bordered`, `nolines` | stripes, borders, no lines |
| `<Img fluid>` | the full width of a phone |
| `<Button bulletproof>` | a rounded button in Outlook, clickable as a whole |
| `<Background repeat>` | a pattern |
| `<Code block>` | a block, even of one line |

## Tailwind

Optional. `composer require tailwindphp/tailwindphp`, then:

```yaml
letterpress:
    css_frameworks: [tailwind]
```

Its classes are read as your own CSS, with the colors and the spacing of your theme:

```demo
<Section class="p-6 mobile:p-4 gap-2 bg-background border rounded-xl text-center">
    <Heading h3 class="text-primary">Step 1</Heading>
    <Text>Confirm your address.</Text>
</Section>
```

| Class | |
|---|---|
| `p-8`, `gap-4`, `rounded-lg`, `border` | the same CSS on a box |
| `bg-surface`, `text-muted` | theme colors, dark by themselves |
| `bg-[#fef3c7]`, `w-[200px]` | any value |
| `w-1/3`, `mobile:w-1/2` | the width of a column, and on phones |
| `mobile:…`, `dark:…`, `hover:…` | phones, the dark mode, hover |

Desktop comes first: a class without a prefix is for the desktop, `mobile:` changes it. A `text-sm` changes the font size
only: add `leading-5`.

## Advanced: Defaults and Variants

For a design system shared by many emails. Most of the time a class is enough.

```yaml
letterpress:
    themes:
        app:
            components:
                Button: { bulletproof: true }        # every <Button>; '*' is every component
            variants:
                Button: { wide: { width: full } }    # <Button wide>
```

`defaults` gives variants or props to the components inside a box: `<Section defaults="Button: wide">`.

When they disagree, the later one wins: the theme, `defaults` around, variants, classes, the props of the tag.

## Common Mistakes

| You see | Do |
|---|---|
| `Variable "Name" does not exist` | `{{ }}` is Twig. For the mail service, write `[[Name]]` |
| "The look is CSS" | move `padding="16"` or `style="…"` into a class |
| `Unknown e-mail component` | an old tag: the message says what to write now |
| the phone CSS does nothing | add `!important` |
| the columns are wider than the email in Outlook | a padding in `vw`: use `px` |
| two cards of different heights | a column has a phone `width`, or the row is `noequal` |
| a variant does nothing | it is named as a prop, or has a value: write `<Button wide>` |
