<?php

namespace App\Controllers;

use Config\Database;

class TenantBranding extends BaseController
{
    public function logo()
    {
        return $this->image('logo_path');
    }

    public function letterhead()
    {
        return $this->image('letterhead_path');
    }

    private function image(string $column)
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(404);
        }

        $tenant = Database::connect()->table('tenants')
            ->select($column)
            ->where('id', $tenantId)
            ->get()->getRowArray();
        $relativePath = $tenant[$column] ?? '';

        if (!str_starts_with($relativePath, 'uploads/tenants/')) {
            return $this->response->setStatusCode(404);
        }

        $imagePath = $this->findBrandingFile($relativePath);
        if (!$imagePath) {
            return $this->response->setStatusCode(404);
        }

        $imageInfo = @getimagesize($imagePath);
        $mime = $imageInfo['mime'] ?? '';
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $this->response->setStatusCode(404);
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'private, max-age=3600')
            ->setBody((string) file_get_contents($imagePath));
    }

    private function findBrandingFile(string $relativePath): ?string
    {
        foreach ([WRITEPATH, FCPATH] as $root) {
            $rootPath = realpath($root);
            $filePath = realpath(rtrim($root, '/\\') . '/' . $relativePath);
            if ($rootPath && $filePath && str_starts_with($filePath, $rootPath . DIRECTORY_SEPARATOR) && is_file($filePath)) {
                return $filePath;
            }
        }

        return null;
    }
}
