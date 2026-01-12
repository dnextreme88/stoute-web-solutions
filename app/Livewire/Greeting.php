<?php

namespace App\Livewire;

use Livewire\Component;

class Greeting extends Component
{
    public $greeting;

    public function mount()
    {
        // Initialize with a default greeting
        $this->updateGreeting();
    }

    public function updateGreeting()
    {

        $hour = now()->hour;
        
        if ($hour < 12) {
            $this->greeting = 'Good morning';
        } elseif ($hour < 18) {
            $this->greeting = 'Good afternoon';
        } else {
            $this->greeting = 'Good evening';
        }
    }

    public function render()
    {
        return view('livewire.greeting');
    }
}