<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEstimateRequest;
use App\Models\EstimateRequest;
use App\Services\EstimateRequestService;
use Illuminate\Http\RedirectResponse;

class EstimateRequestController extends Controller
{
    public function __construct(
        private readonly EstimateRequestService $estimates,
    ) {}

    public function store(StoreEstimateRequest $request): RedirectResponse
    {
        $this->estimates->create($request->validated());

        return back()->with('estimate_submitted', true);
    }
}
