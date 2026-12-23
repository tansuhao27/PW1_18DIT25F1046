<?php
/*
 * Full Name: Tan Su Hao
 * Student Reg. Number: 18DIT25F1046
 * Class: DIT4B
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

namespace App\Booking;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        // Check whether court exists
        if (!isset($this->courts[$courtId])) {
            throw new \InvalidArgumentException(
                "Invalid court ID."
            );
        }

        // Check booking duration
        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException(
                "Booking duration must be 1 to 4 hours."
            );
        }

        // Check time format
        if (!preg_match('/^(?:[01][0-9]|2[0-3]):00$/', $startTime)) {
            throw new \InvalidArgumentException(
                "Invalid booking start time."
            );
        }

        $startHour = (int) substr($startTime, 0, 2);

        // Check starting time
        if ($startHour < 8 || $startHour >= 22) {
            throw new \InvalidArgumentException(
                "Booking must start from 08:00."
            );
        }

        // Check ending time
        if (($startHour + $hours) > 22) {
            throw new \InvalidArgumentException(
                "Booking must end by 22:00."
            );
        }

        $court = $this->courts[$courtId];

        $totalFee = 0.0;

        // Calculate each booked hour
        for ($currentHour = $startHour;
             $currentHour < $startHour + $hours;
             $currentHour++) {

            if ($currentHour >= 17 && $currentHour < 22) {

                $totalFee += $court['peakRate'];

            } else {

                $totalFee += $court['normalRate'];

            }
        }

        // Apply 10% discount for 3 hours or more
        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}