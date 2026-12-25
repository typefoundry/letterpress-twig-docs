# Preview

The text next to the subject in the inbox, the first thing in `<Body>`. Without it, the inbox shows the beginning of the
email.

```twig
<Body>
    <Preview>Your parcel arrives on Thursday</Preview>
    …
</Body>
```

- Put what matters first: some clients show only 40 characters. 200 are kept.
- It is hidden in the email and in its text version.
- The Inbox view of the [preview page](../index.md#preview) shows where each client cuts it.
