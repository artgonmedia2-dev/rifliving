<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\BookingService;
use App\Repositories\BookingRepository;
use App\Repositories\ListingRepository;
use App\Models\User;
use App\Models\Listing;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase;

    private BookingService $bookingService;
    private BookingRepository $bookingRepository;
    private ListingRepository $listingRepository;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->bookingRepository = new BookingRepository();
        $this->listingRepository = new ListingRepository();
        $this->bookingService = new BookingService(
            $this->bookingRepository,
            $this->listingRepository
        );
    }

    /** @test */
    public function it_can_create_a_booking()
    {
        $owner = User::factory()->create(['role' => 'proprietaire']);
        $client = User::factory()->create(['role' => 'client']);
        $listing = Listing::factory()->create(['user_id' => $owner->id, 'status' => 'disponible']);

        $data = [
            'listing_id' => $listing->id,
            'requested_date' => now()->addDays(7),
            'message' => 'Je souhaite visiter ce bien',
        ];

        $booking = $this->bookingService->createBooking($data, $client->id);

        $this->assertInstanceOf(Booking::class, $booking);
        $this->assertEquals($client->id, $booking->client_id);
        $this->assertEquals($listing->id, $booking->listing_id);
        $this->assertEquals('en_attente', $booking->status);
    }

    /** @test */
    public function it_prevents_booking_own_listing()
    {
        $owner = User::factory()->create(['role' => 'proprietaire']);
        $listing = Listing::factory()->create(['user_id' => $owner->id, 'status' => 'disponible']);

        $data = [
            'listing_id' => $listing->id,
            'requested_date' => now()->addDays(7),
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Vous ne pouvez pas réserver votre propre annonce');

        $this->bookingService->createBooking($data, $owner->id);
    }

    /** @test */
    public function it_prevents_booking_unavailable_listing()
    {
        $owner = User::factory()->create(['role' => 'proprietaire']);
        $client = User::factory()->create(['role' => 'client']);
        $listing = Listing::factory()->create(['user_id' => $owner->id, 'status' => 'vendu']);

        $data = [
            'listing_id' => $listing->id,
            'requested_date' => now()->addDays(7),
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Cette annonce n\'est plus disponible');

        $this->bookingService->createBooking($data, $client->id);
    }
}
