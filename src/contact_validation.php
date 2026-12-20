<?php
declare(strict_types=1);

/**
 * Trim raw contact form input fields into a consistent shape.
 *
 * @param array<string, mixed> $input
 * @return array{name: string, email: string, message: string}
 */
function sanitizeContact(array $input): array
{
    return [
        'name' => trim((string) ($input['name'] ?? '')),
        'email' => trim((string) ($input['email'] ?? '')),
        'message' => trim((string) ($input['message'] ?? '')),
    ];
}

/**
 * Validate contact form fields on the server and return human-readable error messages.
 *
 * @param array<string, mixed> $input
 * @return list<string>
 */
function validateContact(array $input): array
{
    $clean = sanitizeContact($input);
    $errors = [];

    if ($clean['name'] === '') {
        $errors[] = 'Name is required.';
    } elseif (strlen($clean['name']) > 100) {
        $errors[] = 'Name must be 100 characters or fewer.';
    }

    if ($clean['email'] === '') {
        $errors[] = 'Email is required.';
    } elseif (strlen($clean['email']) > 254) {
        $errors[] = 'Email must be 254 characters or fewer.';
    } elseif (filter_var($clean['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($clean['message'] === '') {
        $errors[] = 'Message is required.';
    } elseif (strlen($clean['message']) > 2000) {
        $errors[] = 'Message must be 2000 characters or fewer.';
    }

    return $errors;
}

/**
 * Return per-field validation errors for inline form feedback.
 *
 * @param array<string, mixed> $input
 * @return array{name?: string, email?: string, message?: string}
 */
function validateContactByField(array $input): array
{
    $clean = sanitizeContact($input);
    $fieldErrors = [];

    if ($clean['name'] === '') {
        $fieldErrors['name'] = 'Name is required.';
    } elseif (strlen($clean['name']) > 100) {
        $fieldErrors['name'] = 'Name must be 100 characters or fewer.';
    }

    if ($clean['email'] === '') {
        $fieldErrors['email'] = 'Email is required.';
    } elseif (strlen($clean['email']) > 254) {
        $fieldErrors['email'] = 'Email must be 254 characters or fewer.';
    } elseif (filter_var($clean['email'], FILTER_VALIDATE_EMAIL) === false) {
        $fieldErrors['email'] = 'Please enter a valid email address.';
    }

    if ($clean['message'] === '') {
        $fieldErrors['message'] = 'Message is required.';
    } elseif (strlen($clean['message']) > 2000) {
        $fieldErrors['message'] = 'Message must be 2000 characters or fewer.';
    }

    return $fieldErrors;
}

/**
 * Escape text safely before rendering inside HTML output.
 */
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
