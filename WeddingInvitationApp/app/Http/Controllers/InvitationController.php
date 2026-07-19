<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvitationRequest;
use App\Http\Requests\InvitationSectionRequest;
use App\Http\Requests\WeddingProgramRequest;
use App\Models\Invitation;
use App\Models\InvitationAsset;
use App\Services\OptimizedImageStorage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class InvitationController extends Controller
{
    public function __construct(
        private readonly OptimizedImageStorage $optimizedImages
    ) {}

    public function index(Request $request)
    {
        $invitations = $request->user()->invitations()->withCount('guests')->latest()->paginate(12);

        return view('invitations.index', compact('invitations'));
    }

    public function create()
    {
        return view('invitations.create');
    }

    public function store(InvitationRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['bride_name'].' '.$data['groom_name']);
        $data['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('main_image')) {
            $data['main_image_path'] = $this->optimizedImages->store($request->file('main_image'), 'invitations');
        }

        $invitation = Invitation::create($data);

        $this->storeTemplatePages($request, $invitation);

        return redirect()->route('invitations.show', $invitation)->with('status', 'Invitation creee.');
    }

    public function show(Request $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);
        $invitation->load(['sections', 'programs', 'assets']);
        $publicUrl = route('public.invitation.show', $invitation->slug);
        $qrCode = QrCode::size(180)->generate($publicUrl);
        $guestsQuery = $this->invitationGuestsQuery($request, $invitation);
        $allGuests = $invitation->guests();

        return view('invitations.show', [
            'invitation' => $invitation,
            'publicUrl' => $publicUrl,
            'qrCode' => $qrCode,
            'guests' => (clone $guestsQuery)->latest()->paginate(12)->withQueryString(),
            'confirmationFilters' => [
                'q' => (string) $request->string('q'),
                'attendance' => $request->string('attendance')->toString(),
            ],
            'confirmationStats' => [
                'total' => (clone $allGuests)->count(),
                'yes' => (clone $allGuests)->where('attendance', 'yes')->count(),
                'no' => (clone $allGuests)->where('attendance', 'no')->count(),
                'people' => (clone $allGuests)->sum('people_count'),
            ],
        ]);
    }

    public function confirmationsPdf(Request $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);
        $guests = $this->invitationGuestsQuery($request, $invitation)->latest()->get();

        $pdf = Pdf::loadView('invitations.confirmations-pdf', [
            'invitation' => $invitation,
            'guests' => $guests,
            'generatedAt' => now(),
            'filters' => [
                'q' => (string) $request->string('q'),
                'attendance' => $request->string('attendance')->toString(),
            ],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('confirmations-'.$invitation->slug.'-'.now()->format('Ymd-His').'.pdf');
    }

    public function edit(Request $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);

        return view('invitations.edit', compact('invitation'));
    }

    public function update(InvitationRequest $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('main_image')) {
            if ($invitation->main_image_path) {
                Storage::disk('public')->delete($invitation->main_image_path);
            }
            $data['main_image_path'] = $this->optimizedImages->store($request->file('main_image'), 'invitations');
        }

        $this->storeTemplatePages($request, $invitation);

        $invitation->update($data);

        return redirect()->route('invitations.show', $invitation)->with('status', 'Invitation mise a jour.');
    }

    public function destroy(Request $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);
        $invitation->delete();

        return redirect()->route('invitations.index')->with('status', 'Invitation supprimee.');
    }

    public function storeSection(InvitationSectionRequest $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->optimizedImages->store($request->file('image'), 'invitation-sections');
        }

        $invitation->sections()->create($data);

        return back()->with('status', 'Section ajoutee.');
    }

    public function storeProgram(WeddingProgramRequest $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);
        $invitation->programs()->create($request->validated());

        return back()->with('status', 'Programme ajoute.');
    }

    public function storeAsset(Request $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);
        $data = $request->validate([
            'asset' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:160'],
        ]);

        InvitationAsset::create([
            'invitation_id' => $invitation->id,
            'path' => $this->optimizedImages->store($request->file('asset'), 'invitation-assets'),
            'caption' => $data['caption'] ?? null,
        ]);

        return back()->with('status', 'Image ajoutee.');
    }

    private function authorizeInvitation(Request $request, Invitation $invitation): void
    {
        abort_unless($request->user()->isAdmin() || $invitation->user_id === $request->user()->id, 403);
    }

    private function uniqueSlug(string $value): string
    {
        $base = Str::slug($value.' '.now()->format('Ymd'));
        $slug = $base;
        $i = 2;

        while (Invitation::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function storeTemplatePages(InvitationRequest $request, Invitation $invitation): void
    {
        $disk = Storage::disk('public');
        $baseDir = "invitations/{$invitation->id}/pages";

        foreach (['1' => 'page_1_path', '2' => 'page_2_path', '3' => 'page_3_path'] as $num => $attr) {
            if (! $request->hasFile("page_{$num}")) {
                continue;
            }

            if ($invitation->{$attr}) {
                $disk->delete($invitation->{$attr});
            }

            $path = $this->optimizedImages->store($request->file("page_{$num}"), $baseDir);
            $invitation->update([$attr => $path]);
        }
    }

    private function invitationGuestsQuery(Request $request, Invitation $invitation): HasMany
    {
        $query = $invitation->guests()->with('drink');

        if ($request->filled('attendance') && in_array($request->attendance, ['yes', 'no'], true)) {
            $query->where('attendance', $request->attendance);
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $query->where(function (Builder $inner) use ($term) {
                $inner->where('full_name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('message', 'like', "%{$term}%");
            });
        }

        return $query;
    }
}
