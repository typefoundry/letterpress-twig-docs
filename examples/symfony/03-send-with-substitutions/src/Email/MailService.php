<?php

declare(strict_types=1);

namespace App\Email;

/**
 * The client of the API of your mail service that sends one e-mail to many recipients with their substitutions:
 * the HTML is the same for all, the service fills in the values of each one.
 */
interface MailService
{
    /**
     * @param string                                                            $templateEngine the syntax of the substitutions in the HTML: "simple", "liquid", "velocity"
     * @param list<array{email: string, substitutions: array<string, string>}> $recipients
     *
     * @return string the id of the sending
     */
    public function sendBatch(string $templateEngine, string $subject, string $html, string $text, array $recipients): string;
}
