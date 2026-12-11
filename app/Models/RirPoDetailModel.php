<?php
namespace App\Models;

use App\Models\AuditableModel;

class RirPoDetailModel extends AuditableModel
{
    protected $table            = 'rir_po_detail';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'rir_detail_id',
        'po_detail_id',
        'stockcard_detail_id',
        'qty',
        'tenant_id'
    ];
}