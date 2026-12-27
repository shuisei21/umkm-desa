<?php

namespace App\Filament\Seller\Pages;

use App\Enums\DeliveryType;
use App\Enums\PaymentMethodType;
use App\Models\DeliveryMethod;
use App\Models\Shop;
use App\Models\ShopPaymentMethod;
use App\Services\ImageCompressionService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class ShopSettings extends Page
{
    use WithFileUploads;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationLabel = 'Pengaturan Toko';

    protected static ?string $title = 'Pengaturan Toko & Metode Layanan';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.seller.pages.shop-settings';

    public ?Shop $shop = null;

    // Profil Toko
    public string $name = '';

    public string $village_name = '';

    public string $story = '';

    public string $whatsapp_number = '';

    public string $address = '';

    public string $pickup_address = '';

    public string $opening_hours = '';

    // Metode Pengantaran
    public bool $enable_pickup = true;

    public bool $enable_village_courier = false;

    public bool $enable_expedition = false;

    public int $expedition_flat_rate = 15000;

    public bool $use_rajaongkir = false;

    // Tambah Zona Kurir Desa
    public string $new_zone_name = '';

    public int $new_zone_fee = 5000;

    public string $new_zone_eta = '30 - 60 menit';

    // Tambah Slot Pengambilan
    public string $new_slot_day = 'Senin - Sabtu';

    public string $new_slot_start = '09:00';

    public string $new_slot_end = '16:00';

    // Metode Pembayaran
    public bool $enable_cash = true;

    public bool $enable_qris_static = false;

    public bool $enable_qris_dynamic = false;

    public string $qris_account_label = '';

    public $qris_upload = null;

    public function mount(): void
    {
        $this->shop = Auth::user()?->shop;
        if (! $this->shop) {
            return;
        }

        $this->name = (string) $this->shop->name;
        $this->village_name = (string) $this->shop->village_name;
        $this->story = (string) ($this->shop->story ?? '');
        $this->whatsapp_number = (string) $this->shop->whatsapp_number;
        $this->address = (string) ($this->shop->address ?? '');
        $this->pickup_address = (string) ($this->shop->pickup_address ?? '');
        $this->opening_hours = (string) ($this->shop->opening_hours ?? '');

        $methods = $this->shop->deliveryMethods()->get()->keyBy(fn ($m) => $m->type->value);
        $this->enable_pickup = (bool) ($methods['pickup']->is_enabled ?? true);
        $this->enable_village_courier = (bool) ($methods['village_courier']->is_enabled ?? false);
        $this->enable_expedition = (bool) ($methods['expedition']->is_enabled ?? false);
        $this->expedition_flat_rate = (int) ($methods['expedition']->flat_rate ?? 15000);
        $this->use_rajaongkir = (bool) ($methods['expedition']->use_rajaongkir ?? false);

        $payMethods = $this->shop->paymentMethods()->get()->keyBy(fn ($m) => $m->method->value);
        $this->enable_cash = (bool) ($payMethods['cash']->is_enabled ?? true);
        $this->enable_qris_static = (bool) ($payMethods['qris_static']->is_enabled ?? false);
        $this->enable_qris_dynamic = (bool) ($payMethods['qris_dynamic']->is_enabled ?? false);
        $this->qris_account_label = (string) ($payMethods['qris_static']->account_label ?? '');
    }

    public function saveProfile(): void
    {
        if (! $this->shop) {
            return;
        }

        $this->validate([
            'name' => ['required', 'string', 'max:160'],
            'village_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'story' => ['nullable', 'string', 'max:2000'],
            'address' => ['nullable', 'string', 'max:500'],
            'pickup_address' => ['nullable', 'string', 'max:500'],
            'opening_hours' => ['nullable', 'string', 'max:160'],
        ], [
            'name.required' => 'Nama toko wajib diisi.',
            'village_name.required' => 'Nama desa wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $this->shop->update([
            'name' => trim($this->name),
            'village_name' => trim($this->village_name),
            'story' => $this->story,
            'whatsapp_number' => trim($this->whatsapp_number),
            'address' => $this->address,
            'pickup_address' => $this->pickup_address,
            'opening_hours' => $this->opening_hours,
        ]);

        Notification::make()->title('Profil toko berhasil disimpan.')->success()->send();
    }

    public function saveDeliveryAndPayment(ImageCompressionService $compressor): void
    {
        if (! $this->shop) {
            return;
        }

        $this->validate([
            'expedition_flat_rate' => ['required', 'integer', 'min:0'],
            'qris_account_label' => ['nullable', 'string', 'max:120'],
            'qris_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'expedition_flat_rate.min' => 'Tarif ekspedisi tidak boleh negatif.',
            'qris_upload.image' => 'Berkas QRIS harus berupa gambar.',
            'qris_upload.mimes' => 'Format gambar QRIS harus JPG, PNG, atau WebP.',
            'qris_upload.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        if (! $this->enable_pickup && ! $this->enable_village_courier && ! $this->enable_expedition) {
            Notification::make()->title('Aktifkan minimal satu metode pengantaran.')->danger()->send();

            return;
        }

        if (! $this->enable_cash && ! $this->enable_qris_static && ! $this->enable_qris_dynamic) {
            Notification::make()->title('Aktifkan minimal satu metode pembayaran.')->danger()->send();

            return;
        }

        $onlyExpedition = $this->enable_expedition && ! $this->enable_pickup && ! $this->enable_village_courier;
        $onlyCash = $this->enable_cash && ! $this->enable_qris_static && ! $this->enable_qris_dynamic;
        if ($onlyExpedition && $onlyCash) {
            Notification::make()->title('Pembayaran tunai tidak dapat dipakai untuk ekspedisi saja. Aktifkan QRIS atau tambahkan metode pengantaran lain.')->danger()->send();

            return;
        }

        $existingQrisPath = ShopPaymentMethod::where('shop_id', $this->shop->id)
            ->where('method', PaymentMethodType::QrisStatic->value)
            ->value('qris_image_path');

        if ($this->enable_qris_static && ! $this->qris_upload && blank($existingQrisPath)) {
            Notification::make()->title('Unggah gambar QRIS statis terlebih dahulu sebelum mengaktifkannya.')->danger()->send();

            return;
        }

        DeliveryMethod::updateOrCreate(
            ['shop_id' => $this->shop->id, 'type' => DeliveryType::Pickup->value],
            ['is_enabled' => $this->enable_pickup]
        );
        DeliveryMethod::updateOrCreate(
            ['shop_id' => $this->shop->id, 'type' => DeliveryType::VillageCourier->value],
            ['is_enabled' => $this->enable_village_courier]
        );
        DeliveryMethod::updateOrCreate(
            ['shop_id' => $this->shop->id, 'type' => DeliveryType::Expedition->value],
            [
                'is_enabled' => $this->enable_expedition,
                'flat_rate' => max(0, $this->expedition_flat_rate),
                'use_rajaongkir' => $this->use_rajaongkir,
            ]
        );

        ShopPaymentMethod::updateOrCreate(
            ['shop_id' => $this->shop->id, 'method' => PaymentMethodType::Cash->value],
            ['is_enabled' => $this->enable_cash]
        );
        ShopPaymentMethod::updateOrCreate(
            ['shop_id' => $this->shop->id, 'method' => PaymentMethodType::QrisDynamic->value],
            ['is_enabled' => $this->enable_qris_dynamic]
        );

        $qrisData = [
            'is_enabled' => $this->enable_qris_static,
            'account_label' => $this->qris_account_label,
        ];
        if ($this->qris_upload) {
            $qrisData['qris_image_path'] = $compressor->compressAndStore($this->qris_upload, 'qris', maxWidth: 900, quality: 85);
            $this->qris_upload = null;
        }
        ShopPaymentMethod::updateOrCreate(
            ['shop_id' => $this->shop->id, 'method' => PaymentMethodType::QrisStatic->value],
            $qrisData
        );

        Notification::make()->title('Metode pengantaran & pembayaran berhasil diperbarui.')->success()->send();
    }

    public function addZone(): void
    {
        if (! $this->shop) {
            return;
        }

        $this->validate([
            'new_zone_name' => ['required', 'string', 'max:120'],
            'new_zone_fee' => ['required', 'integer', 'min:0'],
            'new_zone_eta' => ['nullable', 'string', 'max:80'],
        ], [
            'new_zone_name.required' => 'Nama dusun atau zona wajib diisi.',
            'new_zone_fee.min' => 'Tarif zona tidak boleh negatif.',
        ]);

        $this->shop->deliveryZones()->create([
            'zone_name' => trim($this->new_zone_name),
            'fee' => max(0, $this->new_zone_fee),
            'estimated_time' => $this->new_zone_eta,
            'is_active' => true,
        ]);

        $this->new_zone_name = '';
        Notification::make()->title('Zona kurir desa ditambahkan.')->success()->send();
    }

    public function deleteZone(int $zoneId): void
    {
        $this->shop?->deliveryZones()->where('id', $zoneId)->delete();
    }

    public function addSlot(): void
    {
        if (! $this->shop) {
            return;
        }

        $this->validate([
            'new_slot_day' => ['required', 'string', 'max:80'],
            'new_slot_start' => ['required', 'date_format:H:i'],
            'new_slot_end' => ['required', 'date_format:H:i', 'after:new_slot_start'],
        ], [
            'new_slot_day.required' => 'Label hari pengambilan wajib diisi.',
            'new_slot_start.date_format' => 'Format jam mulai harus HH:MM.',
            'new_slot_end.date_format' => 'Format jam selesai harus HH:MM.',
            'new_slot_end.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
        ]);

        $this->shop->pickupSlots()->create([
            'day_label' => trim($this->new_slot_day),
            'start_time' => $this->new_slot_start,
            'end_time' => $this->new_slot_end,
            'is_active' => true,
        ]);

        Notification::make()->title('Jadwal ambil di tempat ditambahkan.')->success()->send();
    }

    public function deleteSlot(int $slotId): void
    {
        $this->shop?->pickupSlots()->where('id', $slotId)->delete();
    }
}
