# MobileOnly

Content shown on phones only. Its pair is [DesktopOnly](DesktopOnly.md).

```demo
<MobileOnly>
    <Button href="https://example.com/app" width="full">Track it in the app</Button>
</MobileOnly>
<DesktopOnly>
    <Text>Track it in the app: open example.com/app on your phone.</Text>
</DesktopOnly>
```

Switch the demo to the phone width to see the button.

- **Put only extras here.** Clients without `@media` (the Gmail app with a non-Google account) and Outlook for Windows
  never show it.
- It stays hidden when the e-mail is forwarded in the new Outlook. In a forwarded copy the phone styles may be gone: do
  not count on the block there.
- It is not in the text version.
- Style what is inside, not the component.
- To change a block on phones, not to show it, a class with `@media` is enough.
