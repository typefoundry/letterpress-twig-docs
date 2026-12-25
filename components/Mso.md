# Mso

Content for Outlook for Windows only: the classic one, which draws emails with Word. Its pair is [NotMso](NotMso.md).

```demo
<Style>
    .promo { padding: 24px; background-color: #4f46e5; color: #ffffff; text-align: center; }
    .gradient { background-image: linear-gradient(135deg, #4f46e5, #db2777); }
</Style>
<NotMso>
    <Section class="promo gradient"><Heading h2>Black Friday: −50%</Heading></Section>
</NotMso>
<Mso>
    <Section class="promo"><Heading h2>Black Friday: −50%</Heading></Section>
</Mso>
```

- The preview is a browser: it never shows `Mso`. Test it in Outlook.
- The new Outlook for Windows, Outlook.com and Outlook for Mac and phones show `NotMso`.
- It is not in the text version.
