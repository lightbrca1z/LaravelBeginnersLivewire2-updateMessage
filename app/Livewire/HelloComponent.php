<?php

namespace App\Livewire;

use Livewire\Component;

class HelloComponent extends Component
{
    public $message = "hello, Livewire!";

    public function updateMessage()
    {
        $this->message = "こんにちは、Livewire!";
    }

    public function render()
    {
        return view('livewire.hello-component');
    }
}
