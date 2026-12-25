# Substitution

A value the mail service fills in for each recipient, written the same for every template engine.

```demo
<Text>Hello, <Substitution name="Name" default="customer" />!</Text>
```

The demo shows the default. In an email, `<Html syntax="…">` decides what is written:

| `syntax` | Result |
|---|---|
| `simple` | `{{Name\|customer}}` |
| `liquid` | `{{ Name \| default: "customer" }}` |
| `velocity` | `#if($Name)${Name}#{else}customer#end` |
| `handlebars` | `{{#if Name}}{{Name}}{{else}}customer{{/if}}` |
| `mustache` | `{{#Name}}{{.}}{{/Name}}{{^Name}}customer{{/Name}}` |
| `mailchimp` | `*\|Name\|*`, no default |
| none | `customer` |

| Prop | Default | |
|---|---|---|
| `name` | required | the name of the value |
| `default` | empty | the text when the recipient has no value |

It cannot go into an attribute. There, write the substitution of your engine: `href="[[TrackingUrl]]"`. See
[Substitutions](../index.md#substitutions).
