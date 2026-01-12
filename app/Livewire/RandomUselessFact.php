<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\UselessFact;

class RandomUselessFact extends Component
{
    public $fact;
    public $factCount;

    // When the component mounts, load a random fact.
    public function mount()
    {
        $this->fetchRandomFact();
        $this->factCount = UselessFact::count();
    }

    // This method fetches a random fact from the database.
    public function fetchRandomFact()
    {
        $this->fact = UselessFact::inRandomOrder()->first();
    }

    public function render()
    {
        return view('livewire.random-useless-fact');
    }
}