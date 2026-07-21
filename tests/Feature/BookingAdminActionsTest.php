<?php

use App\Models\SalesSubmission;
use App\Models\User;
use App\Notifications\BookingActionTaken;
use Illuminate\Support\Facades\Notification;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

// ── Helpers ───────────────────────────────────────────────────────────────────

/**
 * Create a minimal accepted SalesSubmission with a linked customer.
 *
 * @return array{customer: User, booking: SalesSubmission}
 */
function makeAcceptedBooking(): array
{
    $customer = User::factory()->create(['role' => 'customer']);

    $booking = SalesSubmission::create([
        'user_id'          => $customer->id,
        'reference_no'     => 'REF-ACT-001',
        'full_name'        => $customer->name,
        'email'            => $customer->email,
        'phone'            => '09000000001',
        'address'          => '1 Test Ave',
        'id_type'          => 'passport',
        'id_number'        => 'P999',
        'room_type'        => 'standard',
        'check_in_date'    => now()->addDays(10)->toDateString(),
        'check_out_date'   => now()->addDays(12)->toDateString(),
        'number_of_guests' => 2,
        'number_of_rooms'  => 1,
        'nights'           => 2,
        'room_subtotal'    => '4000.00',
        'addons_subtotal'  => '0.00',
        'vat_amount'       => '480.00',
        'total_amount'     => '4480.00',
        'terms_accepted'   => true,
        'signature_name'   => $customer->name,
        'approval_status'  => 'accepted',
        'status'           => 'confirmed',
    ]);

    return compact('customer', 'booking');
}

function makeAdminUser(): User
{
    return User::factory()->create(['role' => 'admin']);
}

// ── Cancel booking ────────────────────────────────────────────────────────────

test('admin can cancel an accepted booking and customer is notified', function () {
    Notification::fake();

    ['customer' => $customer, 'booking' => $booking] = makeAcceptedBooking();
    $admin = makeAdminUser();

    $this->actingAs($admin)
        ->patch(route('admin.bookings.cancel', $booking), [
            'admin_notes' => 'Cancelled as requested by guest.',
        ])
        ->assertRedirect(route('admin.messages.index'))
        ->assertSessionHas('success');

    $booking->refresh();

    expect($booking->approval_status)->toBe('rejected');
    expect($booking->status)->toBe('cancelled');
    expect($booking->admin_notes)->toBe('Cancelled as requested by guest.');

    Notification::assertSentTo(
        $customer,
        BookingActionTaken::class,
        fn (BookingActionTaken $n) => $n->action === 'cancelled'
    );
});

test('cancellation requires a reason', function () {
    ['booking' => $booking] = makeAcceptedBooking();
    $admin = makeAdminUser();

    $this->actingAs($admin)
        ->patch(route('admin.bookings.cancel', $booking), [
            'admin_notes' => '',
        ])
        ->assertSessionHasErrors('admin_notes');
});

test('non-admin cannot cancel a booking', function () {
    ['customer' => $customer, 'booking' => $booking] = makeAcceptedBooking();

    $this->actingAs($customer)
        ->patch(route('admin.bookings.cancel', $booking), [
            'admin_notes' => 'Trying to cancel.',
        ])
        ->assertForbidden();
});

// ── Update dates ──────────────────────────────────────────────────────────────

test('admin can update booking dates and customer is notified', function () {
    Notification::fake();

    ['customer' => $customer, 'booking' => $booking] = makeAcceptedBooking();
    $admin = makeAdminUser();

    $newCheckIn  = now()->addDays(15)->toDateString();
    $newCheckOut = now()->addDays(18)->toDateString();

    $this->actingAs($admin)
        ->patch(route('admin.bookings.update-dates', $booking), [
            'check_in_date'  => $newCheckIn,
            'check_out_date' => $newCheckOut,
            'admin_notes'    => 'Dates adjusted per your request.',
        ])
        ->assertRedirect(route('admin.messages.index'))
        ->assertSessionHas('success');

    $booking->refresh();

    expect($booking->check_in_date->toDateString())->toBe($newCheckIn);
    expect($booking->check_out_date->toDateString())->toBe($newCheckOut);
    expect($booking->nights)->toBe(3);

    Notification::assertSentTo(
        $customer,
        BookingActionTaken::class,
        fn (BookingActionTaken $n) => $n->action === 'dates_updated'
    );
});

test('update-dates requires valid check-in and check-out', function () {
    ['booking' => $booking] = makeAcceptedBooking();
    $admin = makeAdminUser();

    $this->actingAs($admin)
        ->patch(route('admin.bookings.update-dates', $booking), [
            'check_in_date'  => '',
            'check_out_date' => '',
        ])
        ->assertSessionHasErrors(['check_in_date', 'check_out_date']);
});

test('check-out must be after check-in when updating dates', function () {
    ['booking' => $booking] = makeAcceptedBooking();
    $admin = makeAdminUser();

    $this->actingAs($admin)
        ->patch(route('admin.bookings.update-dates', $booking), [
            'check_in_date'  => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addDays(8)->toDateString(),
        ])
        ->assertSessionHasErrors('check_out_date');
});

test('non-admin cannot update booking dates', function () {
    ['customer' => $customer, 'booking' => $booking] = makeAcceptedBooking();

    $this->actingAs($customer)
        ->patch(route('admin.bookings.update-dates', $booking), [
            'check_in_date'  => now()->addDays(15)->toDateString(),
            'check_out_date' => now()->addDays(17)->toDateString(),
        ])
        ->assertForbidden();
});
