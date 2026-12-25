<?php

declare(strict_types=1);

namespace App\Email;

use Typefoundry\Letterpress\Email\AsEmail;
use Typefoundry\Letterpress\Email\EmailPreviewInterface;

/**
 * The balance report: $emailRenderer->render(new BalanceEmail(userId: 42, name: 'Ann')).
 * The e-mail passes the user only, <AccountBalance> loads the balance itself.
 */
#[AsEmail(template: 'balance.html.twig')]
final readonly class BalanceEmail implements EmailPreviewInterface
{
    public function __construct(
        public int $userId,
        public string $name,
    ) {
    }

    /**
     * Sample data for the preview (the preview of the Symfony bundle, EmailPreview): the constructor arguments.
     *
     * @return array<string, mixed>
     */
    public static function previewProps(): array
    {
        return ['userId' => 1, 'name' => 'Ann'];
    }
}
