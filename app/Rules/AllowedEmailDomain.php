<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class AllowedEmailDomain implements ValidationRule
{
    /**
     * Allowed email domains.
     *
     * @var array<int, string>
     */
    protected array $allowedDomains = ['gmail.com', 'hotmail.com', 'outlook.com'];

    /**
     * Validate that the email belongs to an allowed domain.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
            // Let the 'email' rule handle format errors.
            return;
        }

        $domain = strtolower((string) substr(strrchr($value, '@') ?: '', 1));

        if (! in_array($domain, $this->allowedDomains, true)) {
            $fail('Empresa o dominio de correo no registrado. Actualmente solo aceptamos Gmail, Hotmail y Outlook.');
        }
    }
}
