<?php

namespace App\Http\Controllers;

use App\Models\Invitation;

class PublicInvitationController extends Controller
{
    public function show(string $slug)
    {
        $invitation = Invitation::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $slideUrls = [];
        for ($i = 1; $i <= 3; $i++) {
            $path = $invitation->{"page_{$i}_path"};
            if ($path) {
                $slideUrls[] = '/storage/'.ltrim($path, '/');
            } else {
                $slideUrls[] = $this->placeholderSlideUrl($i);
            }
        }

        return view('public.invitation', compact('invitation', 'slideUrls'));
    }

    /** Tant qu’une page n’est pas téléversée, graphisme neutre (pas d’image statique dans public). */
    private function placeholderSlideUrl(int $i): string
    {
        return '/invitation-design/placeholder-'.$i.'.svg';
    }
}
