<?php
namespace App\Models;
use App\Models\AuditableModel;

class UserModel extends AuditableModel
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'username',
        'fullname',
        'email',
        'password',
        'role_id',
        'status',
        'access_rights',
        'extra',
        'name_suffix',
        'title_suffix',
        'title_prefix',
        'position',
        'tenant_id',
        'is_super_admin',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true;

    protected $beforeInsert = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash(
                $data['data']['password'],
                PASSWORD_DEFAULT
            );
        }

        return $data;
    }

    public function getUsersWithRoles()
    {
        return $this->select('users.*, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id', 'left')
                    ->findAll();
    }

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            $this->like('username', $searchTerm)
                 ->orLike('email', $searchTerm)
                 ->orLike('fullname', $searchTerm);
        }

        return $this->orderBy('fullname', 'ASC');
    }
}
