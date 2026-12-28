# Letterpress

HTML emails for Symfony: the markup is components, the look is CSS. Letterpress turns them into the tables and inline
styles Outlook and Gmail need.

- **Guide** (this page): from the installation to sending.
- [Components](components.md): every tag, and the CSS it reads.

## Installation

```bash
composer require typefoundry/letterpress-bundle
composer require --dev typefoundry/letterpress-dev-bundle
```

| Package | Where | What |
|---|---|---|
| `letterpress-bundle` | everywhere | builds and sends the emails |
| `letterpress-dev-bundle` | dev | the preview, the profiler panel, the commands |

You make the emails with both, and production has only the first: `composer install --no-dev`. The dev bundle is
optional, the emails are the same without it.

PHP 8.2+, Symfony 6.4, 7 or 8. Without Flex, add the bundles to `config/bundles.php`:

```php
Typefoundry\LetterpressBundle\LetterpressBundle::class => ['all' => true],
Typefoundry\LetterpressDevBundle\LetterpressDevBundle::class => ['dev' => true, 'test' => true],
```

### The Dev Bundle

The preview needs its routes, add this file:

```yaml
# config/routes/letterpress_dev.yaml
when@dev:
    _email_preview:
        resource: '@LetterpressDevBundle/config/routes/preview.php'
        prefix: /_email
```

The Flex recipes of the bundles are [waiting for a review](https://github.com/symfony/recipes-contrib/pull/2157). Once they
are accepted, this command before the installation lets Flex add the file for you:

```bash
composer config extra.symfony.allow-contrib true
```

| | |
|---|---|
| `/_email` | the [preview](#preview) |
| `letterpress:export` | the emails as [HTML files](#utm-cache-export) |
| `letterpress:lint` | the [syntax of the templates](#your-own-components), for the CI |
| `letterpress:web-types` | the autocompletion in PhpStorm |

### With an AI Agent

A skill teaches Claude Code, Codex, Cursor and other coding agents the components and how to check an email. It is in the
dev bundle, and [Symfony AI Mate](https://github.com/symfony/ai-mate) installs it:

```bash
vendor/bin/mate discover
```

Without Mate, take it from GitHub: `npx skills add typefoundry/letterpress-dev-bundle`. For a chat, there is this
documentation [in one file](https://typefoundry.github.io/letterpress-twig-docs/llms-full.txt).

No Symfony? See [Without Symfony](#without-symfony). Laravel and Blade have a documentation of their own, `typefoundry/letterpress-blade-docs`.

## Your First Email

**1. The theme**: one CSS file, the look of all the emails.

```yaml
# config/packages/letterpress.yaml
letterpress:
    themes:
        app:
            default: true
            css: '%kernel.project_dir%/templates/emails/themes/app.css'
    twig_extensions:
        - twig.extension.trans      # |trans
        - twig.extension.routing    # url(), path()
```

```css
/* templates/emails/themes/app.css */
@theme {
    --color-primary: #4f46e5;
    --color-background: #f4f4f5;
    --color-surface: #ffffff;
}
.page { padding: 40px 16px; background-color: var(--color-background); }
.sheet { gap: 24px; padding: 32px; background-color: var(--color-surface); border-radius: 12px; }
@media (max-width: 600px) { .sheet { padding: 24px 16px !important; } }
```

**2. The template**: Twig with components. A template that starts with `<Html>` is an email.

```twig
{# templates/emails/welcome.html.twig #}
<Html>
    <Body class="page">
        <Preview>Your account is ready</Preview>
        <Container class="sheet">
            <Heading>Hello, {{ name }}!</Heading>
            <Text>Everything is set up.</Text>
            <Button :href="url('dashboard')">Open the dashboard</Button>
        </Container>
    </Body>
</Html>
```

**3. The class**: the data. Public properties are the variables of the template, `this` is the object.

```php
// src/Email/WelcomeEmail.php
namespace App\Email;

use Typefoundry\Letterpress\Email\AsEmail;

#[AsEmail(template: 'emails/welcome.html.twig')]
final readonly class WelcomeEmail
{
    public function __construct(public string $name) {}

    public function getSubject(): string
    {
        return 'Welcome, '.$this->name.'!';
    }
}
```

**4. Render it.** `Typefoundry\Letterpress\Twig\EmailRenderer` is autowired:

```php
$html = $this->emailRenderer->render(new WelcomeEmail(name: 'Ann'));
```

`renderHtmlAndText()` also gives `text`, the plain-text version, and `warnings`. With Symfony Mailer there is nothing to
render: see [Sending](#sending).

**5. See it** at `/_email`: the [preview](#preview) of the dev bundle.

## Writing a Template

A tag that starts with a capital letter is a component, the rest is regular Twig and HTML.

```twig
<Button href="https://example.com/{{ id }}">  {# a string #}
<Button :href="url('dashboard')">             {# a colon: a Twig expression #}
<Row reverse>                                 {# a flag: on #}
<Row nostack>                                 {# "no" + a flag: off #}
<Img dark:src="https://example.com/w.png">    {# the dark mode version #}
<Button {{ ...link }}>                        {# spread: the props of an array, the later ones win #}
```

The `twig:` prefix of Symfony UX Twig Components works too, with the same result:

```twig
<Row class="plans" nostack>                   {# JSX Twig, as in this documentation #}
    <Column><Text>Pro</Text></Column>
</Row>

<twig:Row class="plans" nostack>              {# Twig #}
    <twig:Column><twig:Text>Pro</twig:Text></twig:Column>
</twig:Row>
```

Every example of a component has both: the **JSX Twig** and **Twig** tabs. `bare_tags: false` leaves only the prefix.

**The look is always a class**: `padding`, `gap`, `width`, colors. There is no `padding="…"` or `style="…"` on a
component. A look that depends on the data is a computed class name: `class="badge-{{ tone }}"`.

| Where the CSS goes | For |
|---|---|
| the file of the theme | all the emails |
| `<Style href="emails/css/sale.css" />` or `<Style>…</Style>` in the `<Head>` | this email |

Four things differ from a web page:

- space between blocks is the `gap` of the box around them, not margins;
- columns are `<Row>` and `<Column>`, not `flex` or `grid`;
- phones are `@media (max-width: 600px)`, always with `!important`;
- a theme color, `var(--color-…)`, switches to its dark version by itself.

The details are in [CSS of the Boxes](components.md#css-of-the-boxes). Prefer utility classes? Plug in
[Tailwind](components.md#tailwind).

## Theme

```css
/* templates/emails/themes/app.css */
@theme {
    --color-primary: #7c3aed;                                  /* var(--color-primary) */
    --color-on-primary: #ffffff;
    --font-sans: Inter, Helvetica, Arial, sans-serif;
    --font-heading: Georgia, serif;
    --text-base: 16px; --text-base--line-height: 24px;
    --text-h1: 32px; --text-h1--line-height: 40px; --text-h1--mobile: 26px;
    --text-eyebrow: 11px; --text-eyebrow--line-height: 16px;   /* your own: <Text size="eyebrow"> */
    --spacing-gutter: 20px;                                    /* gap: var(--spacing-gutter) */
}

@media (prefers-color-scheme: dark) {
    @theme { --color-primary: #818cf8; --color-surface: #18181b; }
}

@font-face { font-family: Inter; src: url(https://example.com/inter.woff2) format("woff2"); font-weight: 400; }

.Button { padding: 14px 28px; border-radius: 8px; }            /* every <Button> */
.muted { color: var(--color-muted); }                          /* class="muted" */
```

| Variable | |
|---|---|
| `--color-*` | in hex. Built in: `primary`, `on-primary`, `secondary`, `on-secondary`, `success`, `warning`, `danger`, `text`, `heading`, `muted`, `link`, `background`, `surface`, `border` |
| `--font-sans`, `--font-heading` | the fonts |
| `--text-base`, `--text-h1`…`--text-h6` | the sizes; add `--line-height`, `--font-weight`, `--mobile`, `--mobile-line-height` |
| `--text-<name>` | a `<Text size="<name>">`; also `--letter-spacing`, `--text-transform`. Built in: `xs`, `sm`, `lg`, `xl` |
| `--spacing-*` | built in: `xs` 4, `sm` 8, `md` 16, `lg` 24, `xl` 32, `2xl` 48, `3xl` 64 |
| `--radius-button`, `--padding-button` | a button without a class |
| `--container-email`, `--breakpoint-mobile` | the widths of the email and of a phone, 600px both |
| `--color-scheme` | `light only` keeps the Gmail apps from recoloring the email; `light dark` by default |

`@import "parts.css";` includes a file.

**Several themes.** Another theme extends the default one (or `extends:`) and gives only what it changes. A rule with
the same selector replaces the whole rule of the parent.

```yaml
letterpress:
    themes:
        app: { default: true, css: '…/app.css' }
        promo: { css: '…/promo.css' }
```

The email picks it: `<Html theme="promo">`.

## Your Own Components

**A template** in `templates/emails/components/` is a component, the file name is the tag:

```twig
{# templates/emails/components/Card.html.twig #}
{% props title, border = true %}
<Section class="card{{ border ? ' card-border' }}">
    <Heading h3>{{ title }}</Heading>
    {{ content }}
    {% if slots.footer is not empty %}<Text class="muted">{{ slots.footer }}</Text>{% endif %}
</Section>
```

```twig
<Card title="Your order" noborder>
    <Text>Three items, 7 990 ₽.</Text>
    <Slot name="footer">Questions? Reply to this email.</Slot>
</Card>
```

- `{% props %}`: `title` is required, `border` has a default. A true/false default makes a flag.
- `{{ content }}` is what is between the tags, `{{ slots.footer }}` a named slot.
- The other attributes are in `attributes`: `<span {{ attributes.defaults({class: 'badge'}) }}>`.
- A subfolder is a colon: `Order/Line.html.twig` is `<Order:Line>`.
- A component named as a built-in one replaces it.

**A wrapper** passes its attributes on with a spread, `{{ ...attributes }}`, so there is no list of props to keep:

```twig
{# templates/emails/components/PrimaryButton.html.twig #}
<Button {{ ...attributes.defaults({class: 'cta'}) }} bulletproof>{{ content }}</Button>
```

```twig
<PrimaryButton
    href="https://example.com/pay"
    class="wide"
    {# not paid yet: the full width #}
    {{ ...(order.paid ? {} : {width: 'full'}) }}
>
    Pay the order
</PrimaryButton>
```

For an order not paid yet, it is the same as:

```twig
<Button href="https://example.com/pay" class="cta wide" width="full" bulletproof>Pay the order</Button>
```

`defaults()` adds the classes together. With `{{ ...attributes }} class="cta"` the later `class` wins, and `wide` is lost.

**A class** is for logic. Its public properties are the props; it is a service, so inject what you need:

```php
// src/Email/Component/OrderSummary.php
use Typefoundry\Letterpress\Component\AsEmailComponent;

#[AsEmailComponent]
final class OrderSummary
{
    /** @var list<array{title: string, price: float}> */
    public array $items = [];

    public function getTotal(): float
    {
        return array_sum(array_column($this->items, 'price'));
    }
}
```

```twig
{# templates/emails/components/OrderSummary.html.twig #}
{% for item in items %}<Text>{{ item.title }}</Text>{% endfor %}
<Text class="total">Total: {{ this.total }}</Text>
```

`<OrderSummary :items="items" />` renders it. A `mount()` method, if there is one, gets the props first.

The commands below are of the [dev bundle](#the-dev-bundle).

Autocompletion in PhpStorm: `bin/console letterpress:web-types`, again after adding a component.

The syntax of the templates, in the CI: `lint:twig` does not know the components, the emails have a command of their own
with the same options:

```bash
bin/console letterpress:lint templates/emails
bin/console lint:twig templates --excludes=emails
```

## Different Blocks for Each User

The class of the email picks the blocks: each one is an object of [your component](#your-own-components), with its data
in the constructor.

```php
// src/Email/Component/Cart.php
#[AsEmailComponent]
final readonly class Cart
{
    public function __construct(
        public array $items,
    ) {
    }
}
```

```php
// src/Email/WeeklyEmail.php
#[AsEmail(template: 'emails/weekly.html.twig')]
final readonly class WeeklyEmail
{
    /** @var list<object|null> */
    public array $blocks;

    public function __construct(User $user)
    {
        $this->blocks = [
            new Hello($user->name),
            $user->cart ? new Cart($user->cart) : null,
            $user->isNew ? new FirstSteps() : null,
        ];
    }
}
```

```twig
{# templates/emails/weekly.html.twig #}
<Layout>
    {% for block in blocks %}{{ block }}{% endfor %}
</Layout>
```

```php
// $emails is the service EmailRenderer
$email = $emails->renderHtmlAndText(new WeeklyEmail($user));

$mailer->send((new Email())
    ->to($user->email)->subject('Your week')
    ->html($email->html)->text($email->text));
```

- `{{ block }}` prints a component as its tag does; `null` prints nothing.
- `Cart` still has its tag, `<Cart :items="items" />`: the arguments of the constructor are its props.
- All the arguments of such a constructor are public properties. A component that needs services is a tag only.
- Its `mount()` is not called: the object is yours.

When the blocks are always the same, conditions in the template are enough:

```twig
<Hello :name="user.name" />
{% if user.cart %}<Cart :items="user.cart" />{% endif %}
```

## Sending

### Symfony Mailer

A `TemplatedEmail` whose template is a Letterpress email is built by Letterpress, with its text version:

```php
$mailer->send((new TemplatedEmail())
    ->to($user->getEmail())
    ->subject('Your order is paid')
    ->htmlTemplate('emails/order_paid.html.twig')
    ->context(['order' => $order]));
```

This covers the bundles that send a `TemplatedEmail` too, such as `reset-password-bundle`. `->locale('fr')` is the locale
of `|trans`.

**Notifier**: add `use LetterpressEmailNotification;` to a notification that implements `EmailNotificationInterface`. Or
send a `NotificationEmail` yourself; both are in `Typefoundry\LetterpressBundle\Mailer`.

### Substitutions

To send one email to many recipients, render it once and let the mail service fill in the values. Name its template
engine in `syntax`:

```twig
<Html syntax="simple">
    …
    <Heading>Hello, [[Name|customer]]!</Heading>
    <Button href="[[TrackingUrl]]">Track the parcel</Button>
    <Anchor :href="email_unsubscribe_url()">Unsubscribe</Anchor>
</Html>
```

```php
$rendered = $this->emailRenderer->renderHtmlAndText(new OrderShippedEmail());
$this->mailService->sendBatch($rendered->syntax->value, $subject, $rendered->html, $rendered->text, $recipients);
```

`{{ }}` is Twig, filled in now. `[[ ]]` and `[% %]` are for later: they become `{{ }}` and `{% %}` in the email.

| `syntax` | In the template |
|---|---|
| `simple` | `[[Name]]`, `[[Name\|customer]]` |
| `liquid` | `[[ name ]]`, `[% if vip %]…[% endif %]` |
| `velocity` | `$name`, `#if($vip)…#end` |
| `handlebars` | `[[name]]`, `[[#each items]]…[[/each]]` |
| `mustache` | `[[name]]`, `[[#lines]]…[[/lines]]` |
| `mailchimp` | `*\|FNAME\|*`, `*\|IF:VIP\|*…*\|END:IF\|*` |

- [`<Substitution name="Name" default="customer" />`](components/Substitution.md) is written the same for every engine.
- **Data never becomes a substitution**: a customer named `{{Name}}` stays text. Everything Twig prints is escaped; a
  substitution that comes from PHP needs `|raw`.

## Preview

The preview is a package for the development, [the dev bundle](#the-dev-bundle). Open `/_email`.

It shows every email on desktop and phone, in light and dark mode, as text and in the inbox, with its warnings and its
[Can I email](https://www.caniemail.com) compatibility.

The **Clients** tab lists only what you may want to change. It leaves out what Letterpress writes with a fallback: a mail
client without support shows square corners, the fallback font, the light version, or the desktop layout on a phone.

Give an email sample data, and scenarios for the edge cases:

```php
final readonly class CartEmail implements EmailScenariosInterface
{
    public function __construct(public string $name, public array $items) {}

    public static function previewProps(): array
    {
        return ['name' => 'Ann', 'items' => [['title' => 'Jacket', 'price' => 128]]];
    }

    public static function previewScenarios(): array
    {
        return ['Empty cart' => ['items' => []]];   // only what changes
    }
}
```

- Without scenarios, implement `EmailPreviewInterface`.
- An email without a class takes its data from `<name>.preview.json` next to the template.
- `EmailSubstitutionsInterface::previewSubstitutions()` gives the values of a recipient.

## Testing

```php
use Typefoundry\Letterpress\Infrastructure\Testing\EmailAssertions;

final class WelcomeEmailTest extends KernelTestCase
{
    use EmailAssertions;

    public function testWelcomeEmail(): void
    {
        $email = self::getContainer()->get(EmailRenderer::class)->renderHtmlAndText(new WelcomeEmail(name: 'Ann'));

        self::assertEmailContainsText($email, 'Hello, Ann!');
        self::assertEmailHasLink($email, 'https://example.com/dashboard');
        self::assertEmailHasNoErrors($email);
    }
}
```

Also: `assertEmailHasNoWarnings`, `assertEmailHasSubstitution`, `assertEmailHasUnsubscribeLink`,
`assertEmailSizeBelow`, `assertEmailMatchesSnapshot`.

Every rendered email is checked, in production too. The problems go to the Symfony log: errors (over 102 KB, where Gmail
clips the email; relative links), warnings (unsupported CSS, images without `alt`, unknown props) and hints.

## UTM, Cache, Export

**UTM parameters** are added to the links. One email changes them with `<Html :utm="{utm_campaign: 'sale'}">`.

```yaml
letterpress:
    utm:
        parameters: { utm_source: newsletter, utm_campaign: '{email}' }   # {email}: OrderPaidEmail → order-paid
        domains: [example.com]                                            # empty: every link
```

**The cache** keeps the built emails with substitutions and the CSS of Tailwind. It never needs clearing:

```yaml
letterpress:
    cache: { pool: cache.app }
```

**Export**, a command of the [dev bundle](#the-dev-bundle), writes the ready HTML files, for the editor of a mail service or a test in Litmus:

```bash
bin/console letterpress:export public/emails --only=OrderPaidEmail --scenarios
```

## Configuration

All the options with their defaults:

```yaml
# config/packages/letterpress.yaml
letterpress:
    themes:
        app:
            default: true
            extends: ~                # the parent theme; ~: the default one
            css: ~                    # the CSS file of the theme
            components: {}            # default props: Button: { bulletproof: true }
            variants: {}              # named props: Button: { wide: { width: full } } → <Button wide>

    css_frameworks: []                # tailwind, or a service of CssFrameworkInterface
    twig_extensions: []               # Twig extensions of the application, for the emails
    templated_emails: true            # build the TemplatedEmail of Symfony Mailer
    minify: true

    paths: {}                         # template folders outside templates/: path => namespace
    anonymous_template_directory: emails/components
    builtin_components: true
    bare_tags: true                   # <Button>; false: only <twig:Button>
    tag_prefixes: []                  # [mail] → <mail:Button>

    substitution_aliases:
        variable: ['[[', ']]']
        block: ['[%', '%]']

    utm:
        parameters: {}
        domains: []

    cache:
        pool: ~                       # ~: no cache
        html: substitutions           # substitutions | all | none
        css: true
        lifetime: 86400
```

And of the dev bundle:

```yaml
# config/packages/letterpress_dev.yaml
when@dev:
    letterpress_dev:
        emails: []                    # classes autoconfiguration does not find
        locales: []                   # empty: framework.enabled_locales
        inbox_clients: [gmail_web, yandex_web, mailru_web, outlook_web, apple_mail_mac, gmail_app, ios_mail, outlook_app]
        compatibility_clients: [apple-mail, gmail, outlook, yahoo, samsung-email, thunderbird, mail-ru]
```

## Without Symfony

```bash
composer require typefoundry/letterpress-twig
```

```php
use Typefoundry\Letterpress\Theme\ThemeCss;
use Typefoundry\Letterpress\Twig\EmailRendererBuilder;

$renderer = EmailRendererBuilder::create()
    ->addTemplatePath(__DIR__.'/templates')
    ->setTheme(ThemeCss::theme(__DIR__.'/themes/app.css'))
    ->setCacheDirectory(__DIR__.'/var/cache/email')
    ->build();

$html = $renderer->render(new WelcomeEmail(name: 'Ann'));
```

Templates, themes and components work the same; components without a class are in `templates/components/`.

| Method of the builder | |
|---|---|
| `addComponent(Price::class)` | a component with a class |
| `setComponentFactory($factory)` | makes the components with dependencies |
| `addCssFile($path)` | more CSS for all the emails |
| `enableTailwind()` | Tailwind classes |
| `addTwigExtension($extension)` | your filters and functions |
| `setLogger($logger)` | the warnings to a PSR logger |
| `setCache($pool)` | a PSR-6 cache |
| `setUtm($parameters, $domains)` | UTM parameters |

Examples: [Symfony](examples/symfony), [without a framework](../letterpress-twig/examples).
