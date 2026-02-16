<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BIAnalyticsService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    protected BIAnalyticsService $service;

    public function __construct(BIAnalyticsService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $startDate = $request->has('start_date') ? Carbon::parse($request->start_date) : now()->subDays(30);
        $endDate = $request->has('end_date') ? Carbon::parse($request->end_date) : now();
        $city = $request->city;

        $funnel = $this->service->getSalesFunnel($city, $startDate, $endDate);
        $propertyPerformance = $this->service->getPropertyPerformance();
        $marketDemand = $this->service->getMarketDemand();
        $agentPerformance = $this->service->getAgentPerformance();
        $insights = $this->service->getActionableInsights();

        return view('admin.analytics.index', compact(
            'funnel', 
            'propertyPerformance', 
            'marketDemand', 
            'agentPerformance', 
            'insights',
            'startDate',
            'endDate',
            'city'
        ));
    }
}
