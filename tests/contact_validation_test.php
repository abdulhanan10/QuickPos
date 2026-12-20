<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/contact_validation.php';

/**
 * Automated CLI tests for QuickPOS contact form server-side validation.
 * Run locally with: php tests/contact_validation_test.php
 */
$tests = [
    'empty name is rejected' => static function (): bool {
        $errors = validateContact([
            'name' => '',
            'email' => 'person@example.com',
            'message' => 'Interested in QuickPOS Pro.',
        ]);
        return in_array('Name is required.', $errors, true);
    },

    'whitespace-only fields are rejected' => static function (): bool {
        $errors = validateContact([
            'name' => '   ',
            'email' => '   ',
            'message' => "\t\n ",
        ]);
        return in_array('Name is required.', $errors, true)
            && in_array('Email is required.', $errors, true)
            && in_array('Message is required.', $errors, true);
    },

    'invalid email is rejected' => static function (): bool {
        $errors = validateContact([
            'name' => 'Abdul Hanan',
            'email' => 'not-an-email',
            'message' => 'Please share pricing details.',
        ]);
        return in_array('Please enter a valid email address.', $errors, true);
    },

    'empty message is rejected' => static function (): bool {
        $errors = validateContact([
            'name' => 'Abdul Hanan',
            'email' => 'person@example.com',
            'message' => '',
        ]);
        return in_array('Message is required.', $errors, true);
    },

    'valid input is accepted' => static function (): bool {
        $errors = validateContact([
            'name' => 'Abdul Hanan',
            'email' => 'person@example.com',
            'message' => 'Hello QuickPOS team, I would like a demo.',
        ]);
        return $errors === [];
    },

    'overly long name is rejected' => static function (): bool {
        $errors = validateContact([
            'name' => str_repeat('A', 101),
            'email' => 'person@example.com',
            'message' => 'Testing name boundary.',
        ]);
        return in_array('Name must be 100 characters or fewer.', $errors, true);
    },

    'overly long email is rejected' => static function (): bool {
        $longEmail = str_repeat('a', 246) . '@example.com'; // 258 chars (> 254 RFC limit)
        $errors = validateContact([
            'name' => 'Abdul Hanan',
            'email' => $longEmail,
            'message' => 'Testing email length boundary.',
        ]);
        return in_array('Email must be 254 characters or fewer.', $errors, true);
    },

    'per-field validation keys match invalid inputs' => static function (): bool {
        $fieldErrors = validateContactByField([
            'name' => 'Sara',
            'email' => 'invalid@',
            'message' => '',
        ]);
        return !isset($fieldErrors['name'])
            && isset($fieldErrors['email'])
            && isset($fieldErrors['message']);
    },
];

$failed = 0;

foreach ($tests as $name => $test) {
    try {
        if ($test()) {
            echo "[PASS] {$name}\n";
        } else {
            echo "[FAIL] {$name}\n";
            $failed++;
        }
    } catch (Throwable $exception) {
        echo "[FAIL] {$name} - {$exception->getMessage()}\n";
        $failed++;
    }
}

$total = count($tests);
$passed = $total - $failed;
echo "\nSummary: {$passed}/{$total} tests passed, {$failed} failed.\n";

exit($failed === 0 ? 0 : 1);
