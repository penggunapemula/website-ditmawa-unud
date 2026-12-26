<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Public\StatisticsController;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, StatisticsController $statistics)
    {
        return view('operator.reports', $statistics->data($request));
    }

    public function export(Request $request, StatisticsController $statistics)
    {
        return $statistics->pdf($request);
    }
}
