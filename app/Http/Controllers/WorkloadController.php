<?php

namespace App\Http\Controllers;

use App\Services\WorkloadMetricsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkloadController extends Controller
{
    /**
     * Display the workload & statistics page.
     */
    public function index(Request $request, WorkloadMetricsService $metricsService): View
    {
        return view('workload.index', $metricsService->getWorkloadData($request));
    }
}
