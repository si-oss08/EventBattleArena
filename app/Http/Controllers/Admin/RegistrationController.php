<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RejectRegistrationRequest;
use App\Models\Registration;
use App\Models\Tournament;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RegistrationController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = [
            'status' => (string) $request->query('status', RegistrationStatus::Pending->value),
            'tournament' => (string) $request->query('tournament', ''),
        ];

        $registrations = Registration::query()
            ->with([
                'team:id,name,slug,city,logo_path,captain_id',
                'team.captain:id,name,email',
                'team.members',
                'tournament:id,name,slug,max_teams',
                'verifier:id,name',
            ])
            ->when(
                in_array($filters['status'], RegistrationStatus::values(), true),
                fn ($query) => $query->where('status', $filters['status']),
            )
            ->when($filters['tournament'] !== '', fn ($query) => $query->whereHas(
                'tournament',
                fn ($inner) => $inner->where('slug', $filters['tournament']),
            ))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('admin/Registrations/Index', [
            'registrations' => $registrations,
            'filters' => $filters,
            'statuses' => RegistrationStatus::options(),
            'tournaments' => Tournament::query()
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
            'counts' => [
                'pending' => Registration::query()->where('status', RegistrationStatus::Pending->value)->count(),
                'approved' => Registration::query()->where('status', RegistrationStatus::Approved->value)->count(),
                'rejected' => Registration::query()->where('status', RegistrationStatus::Rejected->value)->count(),
            ],
        ]);
    }

    public function approve(Registration $registration, RegistrationService $registrationService): RedirectResponse
    {
        $registrationService->approve($registration, request()->user());

        return back()->with('success', 'Pendaftaran tim '.$registration->team->name.' disetujui.');
    }

    public function reject(RejectRegistrationRequest $request, Registration $registration, RegistrationService $registrationService): RedirectResponse
    {
        $registrationService->reject($registration, $request->user(), $request->validated('note'));

        return back()->with('success', 'Pendaftaran tim '.$registration->team->name.' ditolak.');
    }
}
