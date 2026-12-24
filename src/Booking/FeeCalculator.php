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

        if (!isset($this->courts[$courtId])) {
            throw new \InvalidArgumentException("Invalid court ID.");
        }

        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException("Booking duration must be 1 to 4 hours.");
        }

       if (!preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/', $startTime)) {
            throw new \InvalidArgumentException("Invalid booking start time.");
        }

        $startMinutes = ((int) substr($startTime, 0, 2) * 60)
              + (int) substr($startTime, 3, 2);

        $endMinutes = $startMinutes + ($hours * 60);

        if ($startMinutes < 8 * 60 || $startMinutes >= 22 * 60) {
             throw new \InvalidArgumentException("Booking must start from 08:00.");
        }

        if ($endMinutes > 22 * 60) {
            throw new \InvalidArgumentException("Booking must end by 22:00.");
        }

        $court = $this->courts[$courtId];

        $totalFee = 0.0;

        for ($minute = $startMinutes; $minute < $endMinutes; $minute++) {

            $currentHour = (int) floor($minute / 60);

            if ($currentHour >= 17 && $currentHour < 22) {

                $totalFee += $court['peakRate'] / 60;

            } else {

                $totalFee += $court['normalRate'] / 60;

            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}