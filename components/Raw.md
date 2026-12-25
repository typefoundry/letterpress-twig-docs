# Raw

HTML kept byte for byte: a tracking pixel, a snippet of your mail service.

```demo
<Raw>
<p style="margin: 0; font-size: 13px; color: #666670;">Sent by the shop, 1 Main St.</p>
<img src="https://example.com/open.gif" width="1" height="1" alt="" style="display: block; border: 0;">
</Raw>
```

- Twig inside works.
- Your CSS does **not** reach it: write `style="…"`.
- Nothing adapts it to Outlook or phones.
