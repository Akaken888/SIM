<?php

namespace App\Livewire;

use App\Support\Navigation;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Welcome page. Statistics per role are added in the Dashboard & Reports module.
 */
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render(): View
    {
        $shortcuts = collect(Navigation::for(auth()->user()))
            ->flatMap(fn (array $section): array => $section['items'])
            ->reject(fn (array $item): bool => $item['route'] === 'dashboard')
            ->values();

        return view('livewire.dashboard', ['shortcuts' => $shortcuts]);
    }
}
