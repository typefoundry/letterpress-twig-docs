# Hr

A divider: a 1px line of the `border` color, with 16px above and below.

```demo
<Style>
    hr.dashed { margin: 24px 0; border-top: 2px dashed var(--color-primary); }
</Style>
<Text>Order #10482 · 3 items</Text>
<Hr />
<Text>Total: 7 990 ₽</Text>
<Hr class="dashed" />
```

- Change it with `border-top` and `margin`, in a rule with the tag: `hr.dashed`.
- In the dark mode it takes the dark `border` color. Another one goes in `@media (prefers-color-scheme: dark)`, with
  `!important`.
- No props.
