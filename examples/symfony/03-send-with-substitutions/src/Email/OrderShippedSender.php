<?php

declare(strict_types=1);

namespace App\Email;

use Typefoundry\Letterpress\Twig\EmailRenderer;

/**
 * Sends OrderShippedEmail to many recipients at once: built once, the mail service puts in the values of each recipient.
 */
final readonly class OrderShippedSender
{
    public function __construct(
        private EmailRenderer $emailRenderer,
        private MailService $mailService,
    ) {
    }

    /**
     * @param list<array{email: string, name: string, trackingUrl: string}> $customers
     *
     * @return string the id of the sending
     */
    public function send(array $customers): string
    {
        $email = new OrderShippedEmail(shopName: 'Store.io');

        // 1. Once for everyone: the HTML and the text version, the substitutions kept in both
        $rendered = $this->emailRenderer->renderHtmlAndText($email);

        // 2. The values of each recipient
        $recipients = \array_map(static fn (array $customer): array => [
            'email' => $customer['email'],
            'substitutions' => [
                'Name' => $customer['name'],
                'TrackingUrl' => $customer['trackingUrl'],
            ],
        ], $customers);

        // 3. One request: the template engine the e-mail is built for, from its #[AsEmail]
        return $this->mailService->sendBatch($rendered->syntax->value, $email->getSubject(), $rendered->html, $rendered->text, $recipients);
    }
}
