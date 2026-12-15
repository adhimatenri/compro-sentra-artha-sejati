<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Services\CompanyProfileService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

final class ContactController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService
    ) {}

    public function index(Request $request): View
    {
        $preselectedService = strip_tags(trim((string) $request->query('layanan', '')));

        return view('pages.contact', [
            'contact' => $this->companyProfileService->getContactInfo(),
            'defaultSubject' => $preselectedService !== ''
                ? 'Permintaan Penawaran (RFQ): '.$preselectedService
                : '',
        ]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        /** @var array{name: string, company?: string|null, email: string, subject: string, message: string} $validated */
        $validated = $request->validated();

        Log::info('Pengajuan Kontak / RFQ Baru Diterima', [
            'name' => $validated['name'],
            'company' => $validated['company'] ?? '-',
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Terima kasih, '.$validated['name'].'. Permintaan penawaran/pesan Anda telah kami terima dan akan segera direspons oleh tim kami dalam waktu maksimal 1×24 jam kerja.');
    }
}
