# Code

Code in a line of text, or a block.

```demo
<Text>Run <Code>composer install</Code>, then:</Text>
<Code language="php">
    $order = $orders->find(10482);
    $mailer->send(new OrderPaidEmail($order));
</Code>
```

It is a block when it has a line break, a `language`, a `code` or the `block` flag.

| Prop | Default | |
|---|---|---|
| `language` | | highlighting: `twig`, `html`, `php`, `yaml`, `bash`, `css`, `json` |
| `palette` | `light` | the colors of the highlighting: `light`, `dark` |
| `block` | `false` | a block, even of one line |
| `code` | the content | the code as a string: `:code="snippet"` |

- Between the tags it is Twig. Give a code with `<`, `{{` or `{%` as a string, in `code`.
- A class changes the look: `background-color`, `padding`, `font-size`. A highlighted block keeps its colors and takes
  only a `margin`.
