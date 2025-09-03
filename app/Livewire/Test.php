<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
// use \Livewire\WithPagination;
use Livewire\Component;

class Test extends Component
{
    #[Title('Test Page')]
    public function render()
    {
        return view('livewire.test');
    }
    // public $sortBy = 'date';
    // public $sortDirection = 'desc';
    // public function sort($column)
    // {
    //     if ($this->sortBy === $column) {
    //         $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    //     } else {
    //         $this->sortBy = $column;
    //         $this->sortDirection = 'asc';
    //     }
    // }
    // #[\Livewire\Attributes\Computed]
    // public function orders()
    // {
    //     return \App\Models\Order::query()
    //         ->tap(fn($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
    //         ->paginate(5);
    // }
}


