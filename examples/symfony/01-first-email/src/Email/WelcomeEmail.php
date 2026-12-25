<?php

declare(strict_types=1);

namespace App\Email;

use Typefoundry\Letterpress\Email\AsEmail;
use Typefoundry\Letterpress\Email\EmailPreviewInterface;

/**
 * The welcome e-mail: $emailRenderer->render(new WelcomeEmail(name: 'Ann')).
 *
 * The public properties are the variables of the template: {{ name }}.
 * NONE: everything is put in now, send it with template_engine "none".
 */
#[AsEmail(template: 'welcome.html.twig')]
final readonly class WelcomeEmail implements EmailPreviewInterface
{
    public function __construct(
        public string $name,
    ) {
    }

    public function getSubject(): string
    {
        return \sprintf('Welcome, %s!', $this->name);
    }

    /**
     * Sample data for the preview (the preview of the Symfony bundle, EmailPreview): the constructor arguments.
     *
     * @return array<string, mixed>
     */
    public static function previewProps(): array
    {
        return ['name' => 'Ann'];
    }
}
