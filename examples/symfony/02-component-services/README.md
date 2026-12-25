# 02. Components as Services

In Symfony, a component with a class is a service. So you can inject anything into it: a translator, a repository,
an HTTP client.

```
config/services.yaml                                  component registration
src/Email/Component/Price.php                         price with a translator
src/Email/Component/AccountBalance.php                loads the user balance itself
src/Billing/BalanceProviderInterface.php              where the balance comes from (your service)
templates/emails/components/price.html.twig
templates/emails/components/account_balance.html.twig
src/Email/BalanceEmail.php                            email class
templates/emails/balance.html.twig                    email
```

## 1. Registration

Components must be services with `autoconfigure: true`, so the bundle finds them by `#[AsEmailComponent]`.
Usually you do not need to do anything: the standard `services.yaml` already has it enabled.
See [`config/services.yaml`](config/services.yaml).

## 2. Price: a Component with a Dependency

```php
#[AsEmailComponent(name: 'Price', template: 'components/price.html.twig')]
final class Price
{
    public float $amount = 0;
    public string $currency = 'EUR';

    public function __construct(private readonly TranslatorInterface $translator) {}

    public function getFormatted(): string
    {
        return $this->translator->trans('email.price', ['%amount%' => ..., '%currency%' => $this->currency]);
    }
}
```

Dependencies come in the constructor, props go to public properties. A new object is created for each `<Price>`,
so the props of one tag do not leak into another.

## 3. AccountBalance: a Component That Loads Its Own Data

The email does not need to know the balance in advance. It is enough to pass the user ID:

```twig
<AccountBalance :userId="userId" />
```

The component loads the balance itself in `mount()` and shows a top-up button if the balance is low
([`AccountBalance.php`](src/Email/Component/AccountBalance.php)). This way everything an email block needs is
in one place: data, logic and layout.

## 4. The Email

[`BalanceEmail`](src/Email/BalanceEmail.php) only knows the user, and
[`balance.html.twig`](templates/emails/balance.html.twig) is built from components:

```php
$html = $emailRenderer->render(new BalanceEmail(userId: 42, name: 'Ann'));
```

All data is filled in at build time, so the email is sent with `template_engine: "none"`.

Note the difference: a **component** with a class is a service (dependencies are injected into it), while
an **email** with a class is a plain object with data that you create with `new`.

Next: [03-send-with-substitutions](../03-send-with-substitutions).
