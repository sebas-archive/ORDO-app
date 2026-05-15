<?php

require_once __DIR__ . '/../models/Finance.php';
require_once __DIR__ . '/../../config/database.php';

class FinanceController
{
    private $financeModel;

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $this->financeModel = new Finance($conn);
    }

    public function index(): void
    {
        $uid   = $_SESSION['user_id'];
        $month = $_GET['m'] ?? date('Y-m');

        $summary    = $this->financeModel->monthSummary($uid, $month);
        $byCategory = $this->financeModel->byCategory($uid, $month, 'expense');
        $entries    = $this->financeModel->entries($uid, $month);
        $months6    = $this->financeModel->last6Months($uid);
        $categories = $this->financeModel->categories($uid);

        require_once __DIR__ . '/../views/finance/index.php';
    }

    public function create(): void
    {
        $categories = $this->financeModel->categories($_SESSION['user_id']);
        require_once __DIR__ . '/../views/finance/create.php';
    }

    public function store(array $data): void
    {
        $this->financeModel->createEntry($data, $_SESSION['user_id']);
        $_SESSION['message'] = 'Movimiento registrado.';
        header('Location: /finance');
        exit;
    }

    public function delete(int $id): void
    {
        $this->financeModel->deleteEntry($id, $_SESSION['user_id']);
        $_SESSION['message'] = 'Movimiento eliminado.';
        header('Location: /finance');
        exit;
    }
}
