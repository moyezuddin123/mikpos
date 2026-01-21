<?php namespace App\Models\base;

use CodeIgniter\Model;

class ResellerModel extends Model
{
    protected $db;
    protected $session;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        $this->session = session();
    }

    public function getResellers($user_id)
    {
        return $this->db->table('users')
                        ->where('role', 'reseller')
                        ->get()
                        ->getResult();
    }

    public function getResellerById($reseller_id)
    {
        return $this->db->table('users')
                        ->where('id', $reseller_id)
                        ->where('role', 'reseller')
                        ->get()
                        ->getRow();
    }

    public function createReseller($data)
    {
        $data['role'] = 'reseller';
        return $this->db->table('users')->insert($data);
    }

    public function updateReseller($reseller_id, $data)
    {
        return $this->db->table('users')
                        ->where('id', $reseller_id)
                        ->where('role', 'reseller')
                        ->update($data);
    }

    public function deleteReseller($reseller_id)
    {
        // Also delete reseller packages
        $this->db->table('reseller_packages')
                 ->where('reseller_id', $reseller_id)
                 ->delete();
        
        return $this->db->table('users')
                        ->where('id', $reseller_id)
                        ->where('role', 'reseller')
                        ->delete();
    }

    public function getResellerPackages($reseller_id)
    {
        return $this->db->table('reseller_packages rp')
                        ->select('rp.*, p.package_name, p.package_type, p.profile_name, 
                                  p.price as admin_price, p.validity_days, p.description')
                        ->join('packages p', 'p.id = rp.package_id')
                        ->where('rp.reseller_id', $reseller_id)
                        ->where('rp.status', 'active')
                        ->get()
                        ->getResult();
    }

    public function assignPackageToReseller($data)
    {
        // Check if already assigned
        $existing = $this->db->table('reseller_packages')
                             ->where('reseller_id', $data['reseller_id'])
                             ->where('package_id', $data['package_id'])
                             ->get()
                             ->getRow();

        if ($existing) {
            // Update existing
            return $this->db->table('reseller_packages')
                            ->where('id', $existing->id)
                            ->update($data);
        } else {
            // Insert new
            return $this->db->table('reseller_packages')->insert($data);
        }
    }

    public function removePackageFromReseller($reseller_id, $package_id)
    {
        return $this->db->table('reseller_packages')
                        ->where('reseller_id', $reseller_id)
                        ->where('package_id', $package_id)
                        ->delete();
    }

    public function updateResellerPackagePrice($reseller_id, $package_id, $price)
    {
        return $this->db->table('reseller_packages')
                        ->where('reseller_id', $reseller_id)
                        ->where('package_id', $package_id)
                        ->update(['reseller_price' => $price]);
    }
}
