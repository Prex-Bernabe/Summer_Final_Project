<?php

namespace App\Rules;

use App\Models\SalesSubmission;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Each room type has a fixed number of physical rooms in stock (see
 * ROOM_STOCK below — 3 rooms per type, e.g. Presidential Room 1/2/3).
 * A booking is only blocked once ALL of that type's rooms are already
 * booked (approved or pending) on an overlapping date range.
 *
 * Example: Presidential has 3 rooms. If 2 Presidential bookings already
 * overlap Jul 15–17, a 3rd guest can still book Presidential for Jul
 * 15–17 (fills the last room). A 4th guest cannot — all 3 are taken.
 *
 * Two different room types never share stock — a Standard booking never
 * counts against Deluxe's 3 rooms, and vice versa.
 *
 * Usage (in the step-2 validation of the sales wizard controller):
 *
 *   $data = $request->validate([
 *       'room_type'      => ['required', 'string'],
 *       'check_in_date'  => ['required', 'date', 'after_or_equal:today'],
 *       'check_out_date' => [
 *           'required', 'date', 'after:check_in_date',
 *           new \App\Rules\RoomTypeDateRangeAvailable(
 *               roomType: $request->input('room_type'),
 *               checkIn: $request->input('check_in_date'),
 *               // Pass the current submission's id when this is an
 *               // edit/resubmit flow, so it doesn't conflict with itself.
 *               ignoreSubmissionId: $wizard['submission_id'] ?? null,
 *           ),
 *       ],
 *   ]);
 *
 * If you'd rather not pass room_type/check_in manually, this rule also
 * implements DataAwareRule, so if you attach it under 'check_out_date'
 * (or any field) inside a single $request->validate([...]) call, it will
 * automatically read 'room_type' and 'check_in_date' out of the rest of
 * the request data for you — the constructor args above are optional
 * overrides for cases where the field names differ.
 */
class RoomTypeDateRangeAvailable implements DataAwareRule, ValidationRule
{
    /**
     * Physical rooms available per room type (Standard, Deluxe,
     * Presidential, etc. all get the same stock count here). Bump this
     * per-type later (e.g. a ['standard' => 5, 'deluxe' => 3, ...] map)
     * if different room types end up with different room counts.
     */
    public const ROOM_STOCK = 3;

    /** @var array<string, mixed> */
    protected array $data = [];

    public function __construct(
        protected ?string $roomType = null,
        protected ?string $checkIn = null,
        protected ?string $checkOut = null,
        protected int|string|null $ignoreSubmissionId = null,
    ) {
    }

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        $roomType = $this->roomType ?? ($this->data['room_type'] ?? null);
        $checkIn = $this->checkIn ?? ($this->data['check_in_date'] ?? null);
        // Whichever of check_in_date / check_out_date this rule is NOT
        // attached to still needs a value — fall back to $value when this
        // rule is attached directly to the check_out_date field.
        $checkOut = $this->checkOut ?? ($this->data['check_out_date'] ?? $value);

        if (!$roomType || !$checkIn || !$checkOut) {
            // Other required/date rules on those fields will already
            // report the missing/invalid value — nothing more to do here.
            return;
        }

        $overlappingCount = SalesSubmission::query()
            ->where('room_type', $roomType)
            ->where('approval_status', '!=', 'rejected')
            // Standard "do two ranges overlap" check. Check-out day itself
            // is free (the room turns over that day), so ranges are
            // treated as [check_in, check_out).
            ->where('check_in_date', '<', $checkOut)
            ->where('check_out_date', '>', $checkIn)
            ->when($this->ignoreSubmissionId, fn ($q) => $q->where('id', '!=', $this->ignoreSubmissionId))
            ->count();

        if ($overlappingCount >= self::ROOM_STOCK) {
            $fail('All ' . self::ROOM_STOCK . " {$roomType} rooms are already booked for part of this date range. Please choose different dates, or a different room type.");
        }
    }
}
