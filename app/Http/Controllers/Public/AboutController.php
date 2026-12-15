<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\CompanyProfileService;
use Illuminate\Contracts\View\View;

final class AboutController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService
    ) {}

    public function index(): View
    {
        return view('pages.about', [
            'about' => $this->companyProfileService->getCompanyAboutData(),
        ]);
    }
}
