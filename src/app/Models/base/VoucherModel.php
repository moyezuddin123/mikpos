<?php namespace App\Models\base;

use CodeIgniter\Model;

class VoucherModel extends Model
{
    protected $table = 'vouchers';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'router_id',
        'reseller_id',
        'package_id',
        'voucher_code',
        'voucher_type',
        'username',
        'password',
        'profile',
        'price',
        'validity_days',
        'status',
        'sold_at',
        'expires_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getVouchersByReseller($reseller_id, $router_id = null)
    {
        $builder = $this->where('reseller_id', $reseller_id);
        if ($router_id) {
            $builder->where('router_id', $router_id);
        }
        return $builder->findAll();
    }

    public function getVouchersByOwner($user_id, $router_id = null)
    {
        $builder = $this->where('user_id', $user_id);
        if ($router_id) {
            $builder->where('router_id', $router_id);
        }
        return $builder->findAll();
    }

    public function getVoucherByCode($voucher_code)
    {
        return $this->where('voucher_code', $voucher_code)->first();
    }

    public function createVoucher($data)
    {
        return $this->insert($data);
    }

    public function updateVoucherStatus($voucher_id, $status, $additional_data = [])
    {
        $data = array_merge(['status' => $status], $additional_data);
        return $this->update($voucher_id, $data);
    }

    public function getUnusedVouchers($reseller_id = null, $router_id = null)
    {
        $builder = $this->where('status', 'unused');
        if ($reseller_id) {
            $builder->where('reseller_id', $reseller_id);
        }
        if ($router_id) {
            $builder->where('router_id', $router_id);
        }
        return $builder->findAll();
    }

    public function getSoldVouchers($reseller_id = null, $router_id = null)
    {
        $builder = $this->whereIn('status', ['sold', 'active', 'expired']);
        if ($reseller_id) {
            $builder->where('reseller_id', $reseller_id);
        }
        if ($router_id) {
            $builder->where('router_id', $router_id);
        }
        return $builder->orderBy('sold_at', 'DESC')->findAll();
    }
}
