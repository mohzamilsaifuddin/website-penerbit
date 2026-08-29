<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Security;
use App\Repositories\ContactMessageRepository;
use RuntimeException;

class ContactService
{
    private ContactMessageRepository $contactRepo;

    public function __construct()
    {
        $this->contactRepo = new ContactMessageRepository();
    }

    /**
     * Validate and submit contact form message
     */
    public function sendMessage(array $data, string $clientIp): int
    {
        $name = Security::sanitizeString($data['name'] ?? '');
        $email = filter_var(trim($data['email'] ?? ''), FILTER_VALIDATE_EMAIL) ?: null;
        $phone = Security::sanitizeString($data['phone'] ?? '');
        $subject = Security::sanitizeString($data['subject'] ?? '');
        $message = trim($data['message'] ?? '');

        if (empty($name)) {
            throw new RuntimeException('Nama lengkap wajib diisi.');
        }

        if (empty($email) && empty($phone)) {
            throw new RuntimeException('Mohon cantumkan setidaknya salah satu kontak: Email atau Nomor WhatsApp/Telepon.');
        }

        if (empty($subject)) {
            throw new RuntimeException('Subjek pesan wajib diisi.');
        }

        if (empty($message) || mb_strlen($message) < 10) {
            throw new RuntimeException('Pesan minimal berisi 10 karakter.');
        }

        $ipHash = Security::hashIp($clientIp);

        return $this->contactRepo->create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message,
            'ip_hash' => $ipHash,
        ]);
    }
}
