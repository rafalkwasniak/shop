<?php

namespace Tests\Feature\Mail;

use App\Enums\DeliveryMethod;
use App\Models\EmailMessage;
use App\Models\Order;
use App\Services\OrderMailer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Ostatnie zdanie maila z potwierdzeniem zamówienia zapowiada kolejne kroki —
 * i muszą one pasować do dostawy. „Gotowość do odbioru” ma sens tylko przy
 * odbiorze osobistym; przy kurierze i paczkomacie następny krok to wysyłka.
 */
class OrderConfirmationNextStepsTest extends TestCase
{
    use RefreshDatabase;

    private function outro(DeliveryMethod $delivery): string
    {
        $order = Order::factory()->create(['delivery_method' => $delivery, 'buyer_email' => 'klient@example.test']);

        app(OrderMailer::class)->confirmToCustomer($order);

        return implode(' ', (array) EmailMessage::query()->where('to_email', 'klient@example.test')->latest('id')->firstOrFail()->outro_lines);
    }

    public function test_shipped_orders_announce_shipping(): void
    {
        foreach ([DeliveryMethod::Courier, DeliveryMethod::ParcelLocker] as $delivery) {
            $outro = $this->outro($delivery);

            $this->assertStringContainsString('(przygotowanie, wysyłka)', $outro, $delivery->value);
            $this->assertStringNotContainsString('gotowość do odbioru', $outro, $delivery->value);
        }
    }

    public function test_pickup_orders_announce_readiness_for_collection(): void
    {
        $this->assertStringContainsString('(przygotowanie, gotowość do odbioru)', $this->outro(DeliveryMethod::Pickup));
    }
}
