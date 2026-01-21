<?php namespace App\Models\base;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table = 'packages';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'router_id',
        'package_name',
        'package_type',
        'profile_name',
        'price',
        'validity_days',
        'description',
        'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getPackagesByRouter($router_id, $user_id)
    {
        return $this->where('router_id', $router_id)
                    ->where('user_id', $user_id)
                    ->where('status', 'active')
                    ->findAll();
    }

    public function getPackageById($package_id, $user_id)
    {
        return $this->where('id', $package_id)
                    ->where('user_id', $user_id)
                    ->first();
    }

    public function getActivePackages($user_id)
    {
        return $this->where('user_id', $user_id)
                    ->where('status', 'active')
                    ->findAll();
    }
}
