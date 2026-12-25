# 03. Sending with Substitutions

Sending an "order shipped" notification to several customers at once:

- the email is **built once**: the shared text, styles and components are the same for everyone;
- **the mail service fills in** each recipient's name and tracking link from their substitutions.

```
templates/emails/order_shipped.html.twig   template with simple substitutions, <Html syntax="simple">
src/Email/OrderShippedEmail.php            email class: its data and template
src/Email/OrderShippedSender.php           builds the email once and sends it to every recipient
src/Email/MailService.php                  the client of the API of your mail service
```

## 1. Substitutions in the Template

[`order_shipped.html.twig`](templates/emails/order_shipped.html.twig):

```twig
<Heading>Your order is on its way, [[Name|customer]]!</Heading>
<Button href="[[TrackingUrl]]">Track the parcel</Button>
<Anchor :href="email_unsubscribe_url()">Unsubscribe</Anchor>
```

In the finished email, `[[Name]]` becomes `{{Name}}`, a substitution of the `simple` template engine.
`{{ }}` in a template is Twig, it runs at build time, so substitutions are written in `[[ ]]`.
For details on simple, Liquid and Velocity substitutions, see
[Substitutions](../../../index.md#substitutions).

## 2. Email Class

[`OrderShippedEmail.php`](src/Email/OrderShippedEmail.php) holds what is shared by all recipients:

```php
#[AsEmail(template: 'order_shipped.html.twig')]
final readonly class OrderShippedEmail
{
    public function __construct(public string $shopName) {}

    public function getSubject(): string { return 'Your order is on its way'; }
}
```

## 3. Build and Send

[`OrderShippedSender.php`](src/Email/OrderShippedSender.php):

```php
$email = new OrderShippedEmail(shopName: 'Store.io');
$rendered = $this->emailRenderer->renderHtmlAndText($email);   // HTML and plain-text version

$this->mailService->sendBatch(
    $rendered->syntax->value,                                  // "simple", from <Html syntax="simple">
    $email->getSubject(),
    $rendered->html,
    $rendered->text,
    [
        ['email' => 'ann@example.com', 'substitutions' => ['Name' => 'Ann', 'TrackingUrl' => '…']],
        ['email' => 'bob@example.com', 'substitutions' => ['Name' => 'Bob', 'TrackingUrl' => '…']],
    ],
);
```

The main rule: **the template engine of the request must match the email's template engine.** That is why it is taken
from the render result instead of being written in the request a second time.

Substitutions are kept in the plain-text version too: `Track the parcel ({{TrackingUrl}})`. And if a customer
calls themselves `{{Name}}`, it stays text: the engine escapes data from Twig for the email's template engine.

## 4. The Mail Service

[`MailService.php`](src/Email/MailService.php) is the interface the sender needs: implement it with the API client of
your mail service, the one that sends one HTML to many recipients with their substitutions.
