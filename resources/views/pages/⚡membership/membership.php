<?php

use Livewire\Component;

new class extends Component
{
    public string $mail;

    public function mount($mail = null) {
        $this->mail = \is_null($mail) ? '' : $mail;
    }

    public function render() {
        return $this->view();
    }
};
