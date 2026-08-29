<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\AuditLogRepository;
use App\Repositories\SiteSettingRepository;

class SiteSettingService
{
    private SiteSettingRepository $settingRepo;
    private UploadService $uploadService;
    private AuditLogRepository $auditRepo;

    public function __construct()
    {
        $this->settingRepo = new SiteSettingRepository();
        $this->uploadService = new UploadService();
        $this->auditRepo = new AuditLogRepository();
    }

    public function getAll(): array
    {
        return $this->settingRepo->getAllAsMap();
    }

    public function updateSettings(array $data, array $files = [], ?int $userId = null): void
    {
        // Handle logo upload if present
        if (!empty($files['logo']['tmp_name'])) {
            $logoPath = $this->uploadService->uploadImage($files['logo'], 'settings');
            $data['logo'] = $logoPath;
        }

        // Handle favicon upload if present
        if (!empty($files['favicon']['tmp_name'])) {
            $faviconPath = $this->uploadService->uploadImage($files['favicon'], 'settings');
            $data['favicon'] = $faviconPath;
        }

        $this->settingRepo->setMany($data);
        $this->auditRepo->log($userId, 'update_settings', 'site_settings', null, array_keys($data));
    }
}
