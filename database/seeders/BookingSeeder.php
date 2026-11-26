<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $clients = User::where('role', UserRole::Client->value)->orderBy('id')->get();
        $cars = Car::orderBy('id')->get();

        if ($clients->isEmpty() || $cars->count() < 8 || Booking::query()->exists()) {
            return;
        }

        $comments = [
            'Voiture impeccable, prise en charge rapide et équipe très professionnelle. Je recommande CarRent.',
            'Véhicule propre et récent, aucun frais caché. La réservation en ligne a pris deux minutes.',
            'Très bonne expérience : le personnel nous a expliqué chaque détail et la restitution a été immédiate.',
            'La voiture était parfaite pour notre road trip. Kilométrage généreux et prix très correct.',
            'Service au top, je loue chez CarRent à chaque déplacement professionnel depuis un an.',
            'Agence ponctuelle, véhicule conforme à la description. Petit bémol sur l\'attente au comptoir.',
        ];

        $counter = 0;

        // --- Locations terminées (historique sur 8 mois) ---
        for ($i = 0; $i < 12; $i++) {
            $car = $cars[$i % 12];
            $client = $clients[$i % $clients->count()];
            $start = now()->subMonths(8)->addDays($i * 19)->setTime(0, 0);
            $days = 2 + ($i % 4);

            $booking = $this->makeBooking($client, $car, $start, $days, BookingStatus::Completed, [
                'pickup_location' => 'Centre-ville de Tunis',
                'return_location' => 'Centre-ville de Tunis',
                'insurance' => $i % 2 === 0,
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'payment_method' => ['credit_card', 'bank_transfer', 'cash'][$i % 3],
                'transaction_reference' => 'TX-'.Str::upper(Str::random(10)),
                'status' => PaymentStatus::Paid,
                'paid_at' => $start->copy()->subDay(),
            ]);

            if ($i % 3 !== 2) {
                Review::create([
                    'user_id' => $client->id,
                    'car_id' => $car->id,
                    'booking_id' => $booking->id,
                    'rating' => [5, 5, 4, 5, 4, 3][$i % 6],
                    'comment' => $comments[$counter % count($comments)],
                ]);
                $counter++;
            }
        }

        // --- Réservations confirmées à venir ---
        for ($i = 0; $i < 4; $i++) {
            $car = $cars[$i];
            $client = $clients[($i + 2) % $clients->count()];
            $start = now()->addDays(3 + $i * 5)->setTime(0, 0);

            $booking = $this->makeBooking($client, $car, $start, 3 + $i, BookingStatus::Confirmed, [
                'pickup_location' => 'Centre-ville de Sfax',
                'return_location' => 'Aéroport international de Tunis-Carthage',
                'insurance' => true,
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'payment_method' => $i % 2 === 0 ? 'credit_card' : 'bank_transfer',
                'transaction_reference' => 'TX-'.Str::upper(Str::random(10)),
                'status' => $i < 2 ? PaymentStatus::Paid : PaymentStatus::Pending,
                'paid_at' => $i < 2 ? now() : null,
            ]);
        }

        // --- Réservations en attente ---
        for ($i = 0; $i < 3; $i++) {
            $car = $cars[4 + $i];
            $client = $clients[($i + 4) % $clients->count()];
            $start = now()->addDays(6 + $i * 7)->setTime(0, 0);

            $booking = $this->makeBooking($client, $car, $start, 2 + $i, BookingStatus::Pending, [
                'pickup_location' => 'Centre-ville de Sousse',
                'return_location' => 'Centre-ville de Sousse',
                'notes' => 'Merci de prévoir un siège enfant.',
                'insurance' => false,
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'payment_method' => 'cash',
                'transaction_reference' => 'MAN-'.Str::upper(Str::random(10)),
                'status' => PaymentStatus::Pending,
                'paid_at' => null,
            ]);
        }

        // --- Locations en cours ---
        for ($i = 0; $i < 2; $i++) {
            $car = $cars[7 + $i];
            $client = $clients[($i + 1) % $clients->count()];
            $start = now()->subDays(1 + $i)->setTime(0, 0);

            $booking = $this->makeBooking($client, $car, $start, 5, BookingStatus::Ongoing, [
                'pickup_location' => 'Centre-ville de Tunis',
                'return_location' => 'Aéroport international de Tunis-Carthage',
                'insurance' => true,
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'payment_method' => 'credit_card',
                'transaction_reference' => 'TX-'.Str::upper(Str::random(10)),
                'status' => PaymentStatus::Paid,
                'paid_at' => now()->subDays(2),
            ]);
        }

        // --- Réservations annulées ---
        for ($i = 0; $i < 2; $i++) {
            $car = $cars[9 + $i];
            $client = $clients[($i + 3) % $clients->count()];
            $start = now()->addDays(12 + $i * 4)->setTime(0, 0);

            $booking = $this->makeBooking($client, $car, $start, 3, BookingStatus::Cancelled, [
                'pickup_location' => 'Aéroport international de Djerba-Zarzis',
                'return_location' => 'Aéroport international de Djerba-Zarzis',
                'insurance' => false,
            ]);

            $booking->update(['cancelled_at' => now()->subDays(2)]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'payment_method' => 'credit_card',
                'transaction_reference' => 'TX-'.Str::upper(Str::random(10)),
                'status' => PaymentStatus::Refunded,
                'paid_at' => now()->subDays(5),
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeBooking(User $user, Car $car, Carbon $start, int $days, BookingStatus $status, array $attributes = []): Booking
    {
        $pricePerDay = (float) $car->price_per_day;
        $optionsPrice = ! empty($attributes['insurance']) ? Booking::INSURANCE_FEE * $days : 0.0;

        return Booking::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addDays($days - 1)->toDateString(),
            'pickup_location' => $attributes['pickup_location'],
            'return_location' => $attributes['return_location'],
            'number_of_days' => $days,
            'price_per_day' => $pricePerDay,
            'options_price' => $optionsPrice,
            'total_price' => ($pricePerDay * $days) + $optionsPrice,
            'currency' => 'TND',
            'status' => $status,
            'notes' => $attributes['notes'] ?? null,
            'created_at' => $start->copy()->subDays(4),
            'updated_at' => $start->copy()->subDays(4),
        ]);
    }
}
