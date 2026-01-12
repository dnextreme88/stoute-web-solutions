<?php

namespace App\Livewire;

use App\Models\KnowledgeBase\Article;
use Livewire\Component;
use Livewire\WithPagination;

class KnowledgeBase extends Component
{
    use WithPagination;

    public $search_text = '';
    public $results = [];

    public function updatedSearchText($value)
    {
        $this->reset('results');

        if (!empty($value)) {
            $this->results = Article::whereLike('title', '%' .$value. '%')->get();
        } else {
            $this->get_all_articles();
        }
    }

    public function clear()
    {
        $this->reset('results', 'search_text');

        $this->get_all_articles();
    }

    public function get_all_articles()
    {
        $this->results = Article::all();
    }

    public function mount()
    {
        $this->get_all_articles();
    }

    public function render()
    {
        return view('livewire.knowledge-base');
    }
}
