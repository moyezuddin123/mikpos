<?php namespace App\Controllers\base;

use CodeIgniter\Controller;
use App\Models\base\ResellerModel;
use App\Models\base\PackageModel;
use App\Models\base\VoucherModel;
use App\Models\base\DashboardModel;

class ResellerController extends Controller
{
    public function __construct()
    {
        $this->session = session();
        $this->ResellerModel = new ResellerModel();
        $this->PackageModel = new PackageModel();
        $this->VoucherModel = new VoucherModel();
        $this->DashboardModel = new DashboardModel();
        $this->request = \Config\Services::request();
        $this->db = \Config\Database::connect();
    }

    // Reseller Dashboard
    public function dashboard()
    {
        if (!session()->has('resellerlogged')) {
            return redirect()->to(base_url('/'));
        }

        $reseller_id = $_SESSION['id'];
        $data['packages'] = $this->ResellerModel->getResellerPackages($reseller_id);
        $data['vouchers'] = $this->VoucherModel->getVouchersByReseller($reseller_id);
        $data['unused_count'] = count($this->VoucherModel->getUnusedVouchers($reseller_id));
        $data['sold_count'] = count($this->VoucherModel->getSoldVouchers($reseller_id));

        $data['title'] = 'Reseller Dashboard';
        $data['view'] = 'reseller/dashboard';
        return view('reseller/layout', $data);
    }

    // List vouchers for reseller
    public function vouchers()
    {
        if (!session()->has('resellerlogged')) {
            return redirect()->to(base_url('/'));
        }

        $reseller_id = $_SESSION['id'];
        $router_id = $_SESSION['router_id'] ?? null;

        $data['vouchers'] = $this->VoucherModel->getVouchersByReseller($reseller_id, $router_id);
        $data['packages'] = $this->ResellerModel->getResellerPackages($reseller_id);

        $data['title'] = 'Manage Vouchers';
        $data['view'] = 'reseller/vouchers';
        return view('reseller/layout', $data);
    }

    // Generate vouchers for a package
    public function do_generate_vouchers()
    {
        if (!session()->has('resellerlogged')) {
            $this->session->setFlashdata('error', ['Unauthorized']);
            return redirect()->to(base_url('/'));
        }

        $reseller_id = $_SESSION['id'];
        $package_id = $this->request->getPost('package_id');
        $quantity = $this->request->getPost('quantity');
        $router_id = $this->request->getPost('router_id');

        // Get package details
        $package = $this->db->table('reseller_packages rp')
                           ->select('rp.*, p.*')
                           ->join('packages p', 'p.id = rp.package_id')
                           ->where('rp.package_id', $package_id)
                           ->where('rp.reseller_id', $reseller_id)
                           ->get()
                           ->getRow();

        if (!$package) {
            $this->session->setFlashdata('error', ['Package not found']);
            return redirect()->to(base_url('r/dashboard'));
        }

        // Generate vouchers
        $generated = 0;
        for ($i = 0; $i < $quantity; $i++) {
            $voucher_code = strtoupper(bin2hex(random_bytes(4)));
            $username = 'v' . $voucher_code;
            $password = bin2hex(random_bytes(4));

            $voucher_data = [
                'user_id' => $package->user_id,
                'router_id' => $router_id,
                'reseller_id' => $reseller_id,
                'package_id' => $package_id,
                'voucher_code' => $voucher_code,
                'voucher_type' => $package->package_type,
                'username' => $username,
                'password' => $password,
                'profile' => $package->profile_name,
                'price' => $package->reseller_price,
                'validity_days' => $package->validity_days,
                'status' => 'unused'
            ];

            if ($this->VoucherModel->createVoucher($voucher_data)) {
                $generated++;
            }
        }

        $this->session->setFlashdata('success', ["$generated vouchers generated successfully"]);
        return redirect()->to(base_url('r/dashboard'));
    }
}
