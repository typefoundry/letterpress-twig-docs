<?php

declare(strict_types=1);

namespace App\Email;

use Typefoundry\Letterpress\Email\AsEmail;
use Typefoundry\Letterpress\Email\EmailPreviewInterface;

/**
 * "Your order is on its way", one e-mail for many recipients, template_engine "simple":
 * {{ shopName }} is put in now, [[Name]] and [[TrackingUrl]] are filled by the mail service for each recipient.
 */
#[AsEmail(template: 'order_shipped.html.twig')]
final readonly class OrderShippedEmail implements EmailPreviewInterface
{
    public function __construct(
        public string $shopName,
    ) {
    }

    public function getSubject(): string
    {
        return 'Your order is on its way';
    }

    /**
     * Sample data for the preview (the preview of the Symfony bundle, EmailPreview): the constructor arguments.
     *
     * @return array<string, mixed>
     */
    public static function previewProps(): array
    {
        return ['shopName' => 'Store.io'];
    }
}
