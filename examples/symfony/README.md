# Symfony Examples

The files in the examples are laid out the same way as in an application: `config/`, `src/`, `templates/`. Copy what you need
to your project at the same paths.

| Example | What you will learn |
|---|---|
| [01-first-email](01-first-email) | your first email: a template, an email class and a preview in the browser |
| [02-component-services](02-component-services) | components as services: a translator and data from your own services right in the component |
| [03-send-with-substitutions](03-send-with-substitutions) | sending with the mail service: the email is built once, the mail service fills in the names and links |

The emails in all examples are classes with `#[AsEmail]`: the email data goes in the constructor, the template in the attribute.

The template syntax and built-in components are described in the
[Components](../../components.md), and plain PHP examples with explanations are in
[the examples of the Twig package](../../../letterpress-twig/examples).
