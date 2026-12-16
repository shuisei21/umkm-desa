<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Notifikasi')]
class NotificationList extends Component
{
    public function markAllAsRead(): void
    {
        Auth::user()?->unreadNotifications->markAsRead();
    }

    public function render()
    {
        return view('livewire.notification-list', [
            'notifications' => Auth::user()?->notifications()->latest()->take(30)->get() ?? collect(),
        ]);
    }
}
