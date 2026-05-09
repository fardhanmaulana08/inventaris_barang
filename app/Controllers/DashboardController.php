<?php
// ============================================================
// FILE: app/Controllers/DashboardController.php
// ============================================================

namespace Controllers;

use Core\Controller;
use Models\BarangModel;
use Models\RiwayatStokModel;
use Models\UserModel;

class DashboardController extends Controller
{
    private BarangModel      $barangModel;
    private RiwayatStokModel $riwayatModel;
    private UserModel        $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->barangModel  = new BarangModel();
        $this->riwayatModel = new RiwayatStokModel();
        $this->userModel    = new UserModel();
    }

    // GET /dashboard
    public function index(): void
    {
        $this->requireLogin(); // Wajib login

        $statsBarang  = $this->barangModel->getStats();
        $statHariIni  = $this->riwayatModel->getStatHariIni();
        $stokRendah   = $this->barangModel->getStokRendah();
        $riwayatBaru  = $this->riwayatModel->getAllWithRelations(10);
        $totalUser    = $this->userModel->count();

        $this->view('dashboard.index', [
            'title'       => 'Dashboard — ' . APP_NAME,
            'currentUser' => $this->getCurrentUser(),
            'isAdmin'     => $this->isAdmin(),
            'statsBarang' => $statsBarang,
            'statHariIni' => $statHariIni,
            'stokRendah'  => $stokRendah,
            'riwayatBaru' => $riwayatBaru,
            'totalUser'   => $totalUser,
        ]);
    }
}
