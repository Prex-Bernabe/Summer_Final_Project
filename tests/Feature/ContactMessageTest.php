<?php

use App\Models\ContactMessage;
use App\Models\SalesSubmission;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Support\Facades\Notification;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

// ── Helpers ──────────────────────────────────────────────────────────────────

function makeCustomer(): User
{
    return User::factory()->create(['role' => 'customer']);
}

function makeAdmin(): User
{
    return User::factory()->create(['role' => 'admin']);
}

// ── Customer: contact form ────────────────────────────────────────────────────

test('customer can view the contact form', function () {
    $customer = makeCustomer();

    $this->actingAs($customer)
        ->get(route('contact.create'))
        ->assertOk()
        ->assertViewIs('contact.create');
});

test('guest is redirected away from the contact form', function () {
    $this->get(route('contact.create'))
        ->assertRedirect(route('login'));
});

test('customer can send a message and admin is notified', function () {
    Notification::fake();

    $customer = makeCustomer();
    $admin = makeAdmin();

    $this->actingAs($customer)
        ->post(route('contact.store'), [
            'request_type' => 'general',
            'subject' => 'Cancel my booking',
            'message' => 'Please cancel booking REF001 due to change of plans.',
        ])
        ->assertRedirect(route('contact.create'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('contact_messages', [
        'user_id' => $customer->id,
        'subject' => 'Cancel my booking',
        'is_read'  => false,
    ]);

    Notification::assertSentTo($admin, NewContactMessage::class);
});

test('customer message requires subject and message body', function () {
    $customer = makeCustomer();

    $this->actingAs($customer)
        ->post(route('contact.store'), [])
        ->assertSessionHasErrors(['subject', 'message']);
});

test('customer cannot reference a booking that belongs to another user', function () {
    $customer = makeCustomer();
    $otherCustomer = makeCustomer();

    // Insert a minimal submission row belonging to another user without a factory.
    $booking = SalesSubmission::create([
        'user_id'          => $otherCustomer->id,
        'reference_no'     => 'REF-OTHER-001',
        'full_name'        => $otherCustomer->name,
        'email'            => $otherCustomer->email,
        'phone'            => '09000000000',
        'address'          => '123 Test St',
        'id_type'          => 'passport',
        'id_number'        => 'P123456',
        'room_type'        => 'standard',
        'check_in_date'    => now()->addDays(5)->toDateString(),
        'check_out_date'   => now()->addDays(7)->toDateString(),
        'number_of_guests' => 1,
        'number_of_rooms'  => 1,
        'nights'           => 2,
        'room_subtotal'    => 2000,
        'addons_subtotal'  => 0,
        'vat_amount'       => 240,
        'total_amount'     => 2240,
        'terms_accepted'   => true,
        'signature_name'   => $otherCustomer->name,
        'approval_status'  => 'pending',
    ]);

    $this->actingAs($customer)
        ->post(route('contact.store'), [
            'request_type'        => 'general',
            'subject'             => 'Test',
            'message'             => 'Trying to reference someone else\'s booking.',
            'sales_submission_id' => $booking->id,
        ])
        ->assertStatus(404);
});

// ── Admin: messages inbox ─────────────────────────────────────────────────────

test('admin can view the messages inbox', function () {
    $admin = makeAdmin();
    ContactMessage::factory()->count(3)->create();

    $this->actingAs($admin)
        ->get(route('admin.messages.index'))
        ->assertOk()
        ->assertViewIs('admin.messages.index')
        ->assertViewHas('messages');
});

test('non-admin cannot access the messages inbox', function () {
    $customer = makeCustomer();

    $this->actingAs($customer)
        ->get(route('admin.messages.index'))
        ->assertForbidden();
});

test('admin can filter inbox to show only unread messages', function () {
    $admin = makeAdmin();
    ContactMessage::factory()->count(2)->create(['is_read' => false]);
    ContactMessage::factory()->count(3)->read()->create();

    $this->actingAs($admin)
        ->get(route('admin.messages.index', ['filter' => 'unread']))
        ->assertOk()
        ->assertViewHas('messages', fn ($msgs) => $msgs->total() === 2);
});

test('admin can view a single message and it is marked as read', function () {
    $admin = makeAdmin();
    $message = ContactMessage::factory()->create(['is_read' => false]);

    $this->actingAs($admin)
        ->get(route('admin.messages.show', $message))
        ->assertOk()
        ->assertViewIs('admin.messages.show');

    $this->assertDatabaseHas('contact_messages', [
        'id'      => $message->id,
        'is_read' => true,
    ]);
});

test('admin can mark a single message as read via PATCH', function () {
    $admin = makeAdmin();
    $message = ContactMessage::factory()->create(['is_read' => false]);

    $this->actingAs($admin)
        ->patch(route('admin.messages.read', $message))
        ->assertRedirect();

    $this->assertDatabaseHas('contact_messages', [
        'id'      => $message->id,
        'is_read' => true,
    ]);
});

test('admin can mark all messages as read', function () {
    $admin = makeAdmin();
    ContactMessage::factory()->count(4)->create(['is_read' => false]);

    $this->actingAs($admin)
        ->patch(route('admin.messages.read-all'))
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('contact_messages', ['is_read' => false]);
});
