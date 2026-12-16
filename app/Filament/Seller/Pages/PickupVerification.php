<?php

namespace App\Filament\Seller\Pages;

use App\Actions\Order\VerifyPickupCodeAction;
use App\Models\Order;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PickupVerification extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationLabel = 'Verifikasi Pengambilan';

    protected static ?string $title = 'Verifikasi Kode Ambil di Tempat';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.seller.pages.pickup-verification';

    public string $pickup_code = '';

    public ?int $cash_received = null;

    public ?Order $verifiedOrder = null;

    public function verifyCode(VerifyPickupCodeAction $verifyAction): void
    {
        $shop = Auth::user()?->shop;
        if (! $shop) {
            Notification::make()->title('Toko tidak ditemukan.')->danger()->send();

            return;
        }

        try {
            $this->verifiedOrder = $verifyAction->execute(
                shop: $shop,
                pickupCode: $this->pickup_code,
                actor: Auth::user(),
                cashReceivedAmount: $this->cash_received,
            );

            $this->pickup_code = '';
            $this->cash_received = null;

            Notification::make()
                ->title("Pengambilan pesanan {$this->verifiedOrder->order_number} berhasil diverifikasi!")
                ->success()
                ->send();
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?? 'Kode pengambilan tidak valid.';
            Notification::make()->title($msg)->danger()->send();
        }
    }
}
