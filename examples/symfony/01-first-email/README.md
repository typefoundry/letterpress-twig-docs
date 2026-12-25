# 01. Your First Email in Symfony

```
config/packages/letterpress.yaml     where the email templates and styles are
templates/emails/welcome.html.twig    email
templates/emails/css/email.css        email styles
src/Email/WelcomeEmail.php            email class: data, template and test data for the preview
config/routes/dev/letterpress.yaml   email preview at /_email
```

**1. Configuration** [`letterpress.yaml`](config/packages/letterpress.yaml): the email templates are in
`templates/emails`, and the application's styles and `|trans`/`url()` are available to them.

**2. Template** [`welcome.html.twig`](templates/emails/welcome.html.twig): built-in components and plain Twig.
The look is the classes of [`email.css`](templates/emails/css/email.css), which the email adds itself: `<Style href="css/email.css" />`.
Texts come from the application's translations (`|trans`), links are built from routes (`url()`).

**3. Email class** [`WelcomeEmail.php`](src/Email/WelcomeEmail.php): the email data goes in the constructor,
the template in the attribute:

```php
#[AsEmail(template: 'welcome.html.twig')]
final readonly class WelcomeEmail
{
    public function __construct(public string $name) {}
}
```

The email is built wherever you have `EmailRenderer` (it comes through autowiring):

```php
$html = $emailRenderer->render(new WelcomeEmail(name: 'Ann'));
```

The email class does not need to be registered: it is a plain object with data, not a service.

**4. Preview.** Install the dev bundle, `composer require --dev typefoundry/letterpress-dev-bundle`, add its routes,
[`config/routes/dev/letterpress.yaml`](config/routes/dev/letterpress.yaml), and give the email
class test data with `EmailPreviewInterface`:

```php
final readonly class WelcomeEmail implements EmailPreviewInterface
{
    public function __construct(public string $name) {}

    public static function previewProps(): array
    {
        return ['name' => 'Ann'];
    }
}
```

Open `/_email`: on the left are all emails of the application, on the right the selected one, at desktop or mobile width, with its HTML
and plain-text version. In dev, email templates are rebuilt on every change, so just reload the page.

Next: [02-component-services](../02-component-services).
