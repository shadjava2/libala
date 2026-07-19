<?php

namespace App\Http\Controllers;

use App\Http\Requests\RsvpRequest;
use App\Models\Drink;
use App\Models\Invitation;
use Database\Seeders\DrinkSeeder;
use Illuminate\View\View;

class RsvpController extends Controller
{
    public function create(string $slug): View
    {
        $invitation = Invitation::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        if (! Drink::query()->exists()) {
            (new DrinkSeeder)->run();
        }

        $drinksAlcohol = Drink::query()->where('category', Drink::ALCOHOL)->orderBy('sort_order')->get();
        $drinksNoAlcohol = Drink::query()->where('category', Drink::NO_ALCOHOL)->orderBy('sort_order')->get();

        return view('public.rsvp', compact('invitation', 'drinksAlcohol', 'drinksNoAlcohol'));
    }

    public function store(RsvpRequest $request, string $slug)
    {
        $invitation = Invitation::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $guest = $invitation->guests()->create($request->validated());

        return view('public.thank-you', compact('invitation', 'guest'));
    }
}
