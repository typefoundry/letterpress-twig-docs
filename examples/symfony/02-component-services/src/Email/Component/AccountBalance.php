<?php

declare(strict_types=1);

namespace App\Email\Component;

use App\Billing\BalanceProviderInterface;
use Typefoundry\Letterpress\Component\AsEmailComponent;

/**
 * <AccountBalance :userId="user.id" />
 *
 * Loads its data itself: the e-mail passes the id of the user only.
 */
#[AsEmailComponent(name: 'AccountBalance', template: 'components/account_balance.html.twig')]
final class AccountBalance
{
    /** Public properties are variables of the template: {{ amount }}, {{ currency }}, {{ isLow }} */
    public float $amount = 0.0;
    public string $currency = 'USD';
    public bool $isLow = false;

    public function __construct(
        private readonly BalanceProviderInterface $balanceProvider,
    ) {
    }

    /**
     * Called first, takes the "userId" prop.
     */
    public function mount(int $userId): void
    {
        $balance = $this->balanceProvider->getBalance($userId);

        $this->amount = $balance['amount'];
        $this->currency = $balance['currency'];
        $this->isLow = $balance['amount'] < $balance['lowThreshold'];
    }
}
