<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'clientsCount' => User::where('role', 'client')->count(),
            'invitationsCount' => Invitation::count(),
            'confirmationsCount' => Guest::count(),
        ]);
    }

    public function clients()
    {
        return view('admin.clients', [
            'clients' => User::where('role', 'client')->latest()->paginate(20),
        ]);
    }

    public function invitations()
    {
        return view('admin.invitations', [
            'invitations' => Invitation::with('user')->latest()->paginate(20),
        ]);
    }

    public function confirmations(Request $request)
    {
        $query = $this->confirmationQuery($request);

        return view('admin.confirmations', [
            'guests' => (clone $query)->latest()->paginate(30)->withQueryString(),
            'filters' => [
                'q' => (string) $request->string('q'),
                'attendance' => $request->string('attendance')->toString(),
            ],
            'stats' => [
                'total' => (clone $query)->count(),
                'yes' => (clone $query)->where('attendance', 'yes')->count(),
                'no' => (clone $query)->where('attendance', 'no')->count(),
                'people' => (clone $query)->sum('people_count'),
            ],
        ]);
    }

    public function confirmationsPdf(Request $request)
    {
        $guests = $this->confirmationQuery($request)->latest()->get();

        $pdf = Pdf::loadView('admin.confirmations-pdf', [
            'guests' => $guests,
            'generatedAt' => now(),
            'filters' => [
                'q' => (string) $request->string('q'),
                'attendance' => $request->string('attendance')->toString(),
            ],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('confirmations-'.now()->format('Ymd-His').'.pdf');
    }

    public function templates()
    {
        return view('admin.templates');
    }

    private function confirmationQuery(Request $request): Builder
    {
        $query = Guest::query()->with(['invitation.user', 'drink']);

        if ($request->filled('attendance') && in_array($request->attendance, ['yes', 'no'], true)) {
            $query->where('attendance', $request->attendance);
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $query->where(function (Builder $inner) use ($term) {
                $inner->where('full_name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhereHas('invitation', function (Builder $inv) use ($term) {
                        $inv->where('bride_name', 'like', "%{$term}%")
                            ->orWhere('groom_name', 'like', "%{$term}%");
                    });
            });
        }

        return $query;
    }
}
