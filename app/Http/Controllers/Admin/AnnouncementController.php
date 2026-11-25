<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class AnnouncementController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Announcements/Index', [
            'announcements' => Announcement::query()
                ->with('tournament:id,name,slug')
                ->latest('published_at')
                ->latest()
                ->paginate(12),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/Announcements/Create', [
            'tournaments' => $this->tournamentOptions(),
        ]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        Announcement::create($request->validated());

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement): Response
    {
        return Inertia::render('admin/Announcements/Edit', [
            'announcement' => $announcement,
            'tournaments' => $this->tournamentOptions(),
        ]);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($request->validated());

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * @return Collection<int, array{id: int, name: string, slug: string}>
     */
    private function tournamentOptions(): Collection
    {
        return Tournament::query()->orderBy('name')->get(['id', 'name', 'slug']);
    }
}
