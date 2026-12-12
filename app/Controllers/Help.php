<?php

namespace App\Controllers;

class Help extends BaseController
{
    public function index()
    {
        $manualPath = ROOTPATH . 'docs/tenant-user-manual.html';
        if (!is_file($manualPath)) {
            return $this->response->setStatusCode(404)->setBody('The LucasPMS tenant manual is unavailable.');
        }

        $html = file_get_contents($manualPath);
        $html = str_replace(
            ['{{APP_URL}}', '{{PDF_URL}}'],
            [base_url('/'), base_url('help/manual.pdf')],
            $html
        );

        return $this->response
            ->setHeader('Content-Type', 'text/html; charset=UTF-8')
            ->setBody($html);
    }

    public function pdf()
    {
        $pdfPath = ROOTPATH . 'docs/tenant-user-manual.pdf';
        if (!is_file($pdfPath)) {
            return $this->response->setStatusCode(404)->setBody('The LucasPMS tenant manual PDF is unavailable.');
        }

        return $this->response->download($pdfPath, null)->setFileName('LucasPMS-Tenant-User-Manual.pdf');
    }
}
