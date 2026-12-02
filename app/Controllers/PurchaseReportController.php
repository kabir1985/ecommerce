<?php

namespace App\Controllers;

use App\Models\ReportModel;

class PurchaseReportController extends BaseController
{
    protected $reportModel;
    protected $db;

    public function __construct()
    {
        $this->reportModel = new ReportModel();
        $this->db = db_connect();
    }

    public function index()
    {
        $startDate = $this->request->getGet('startDate');
        $endDate   = $this->request->getGet('endDate');

        $data = [
            'title' => 'Purchase Report',

            'purchase_report' =>
                $this->reportModel->getPurchaseReport(
                    $startDate,
                    $endDate
                ),

            'startDate' => $startDate,
            'endDate'   => $endDate,
        ];

        return view('report/purchase_report', $data);
    }
}