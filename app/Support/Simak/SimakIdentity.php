<?php

namespace App\Support\Simak;

/** Identitas pengguna yang dikirim SIMAK-NG lewat klaim token. */
final class SimakIdentity
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $role,
        public readonly ?string $nim = null,
        public readonly ?string $nidn = null,
        public readonly ?int $entryYear = null,
        public readonly ?string $studyProgramCode = null,
        public readonly ?string $facultyCode = null,
        public readonly ?string $phone = null,
    ) {}

    /** @param array<string,mixed> $c */
    public static function fromClaims(array $c): self
    {
        $id = trim((string) ($c['sub'] ?? ''));
        $name = trim((string) ($c['name'] ?? ''));
        if ($id === '' || $name === '') {
            throw new SimakTokenException('Data pengguna dari SIMAK-NG tidak lengkap (sub/name).');
        }

        $email = strtolower(trim((string) ($c['email'] ?? '')));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email = strtolower(preg_replace('/[^A-Za-z0-9._-]/', '', $id)).'@'.config('simak.sso.fallback_email_domain');
        }

        return new self(
            id: $id,
            name: mb_substr($name, 0, 150),
            email: $email,
            role: strtolower(trim((string) ($c['role'] ?? ''))),
            nim: isset($c['nim']) ? (string) $c['nim'] : null,
            nidn: isset($c['nidn']) ? (string) $c['nidn'] : null,
            entryYear: isset($c['entry_year']) ? (int) $c['entry_year'] : null,
            studyProgramCode: isset($c['study_program']) ? (string) $c['study_program'] : null,
            facultyCode: isset($c['faculty']) ? (string) $c['faculty'] : null,
            phone: isset($c['phone']) ? (string) $c['phone'] : null,
        );
    }
}
