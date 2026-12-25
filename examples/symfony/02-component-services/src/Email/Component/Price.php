<?php

declare(strict_types=1);

namespace App\Email\Component;

use Symfony\Contracts\Translation\TranslatorInterface;
use Typefoundry\Letterpress\Component\AsEmailComponent;

/**
 * <Price :amount="19.9" currency="USD" />
 *
 * A service: the dependencies come to the constructor, the props to the public properties.
 */
#[AsEmailComponent(name: 'Price', template: 'components/price.html.twig')]
final class Price
{
    public float $amount = 0.0;
    public string $currency = 'EUR';

    public function __construct(
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * {{ this.formatted }}; translations: email.price: "%amount% %currency%"
     */
    public function getFormatted(): string
    {
        return $this->translator->trans('email.price', [
            '%amount%' => \number_format($this->amount, 2, '.', ' '),
            '%currency%' => $this->currency,
        ]);
    }
}
