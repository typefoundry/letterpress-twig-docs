# DesktopOnly

Content hidden on phones. Its pair is [MobileOnly](MobileOnly.md).

```demo
<DesktopOnly>
    <Table :head="['Item', 'Size', 'Price']" :rows="[['Wool coat', 'M', '12 990 ₽'], ['Leather boots', '39', '8 490 ₽']]" />
</DesktopOnly>
<MobileOnly>
    <Text>2 items, 21 480 ₽</Text>
</MobileOnly>
```

- **Put the full version here.** Clients without `@media` show it on phones too.
- It is in the text version.
- Style what is inside, not the component.
