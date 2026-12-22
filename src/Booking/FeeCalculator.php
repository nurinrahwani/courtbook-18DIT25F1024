
<?php
/*
 * Full Name: [Nurin Rahwani binti Hasran]
 * Student Reg. Number: [18DIT25F1024]
 * Class: [SW4_G1]
 * Track & Group: [Your Track & Group]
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
            throw new \InvalidArgumentException(
                "Invalid court ID."
            );
        }

        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException(
                "Booking must be 1 to 4 hours."
            );
        }

        if (!preg_match('/^\d{2}:00$/', $startTime)) {
            throw new \InvalidArgumentException(
                "Invalid start time."
            );
        }

        $startHour = (int) substr($startTime, 0, 2);

        if (
            $startHour < 8 ||
            $startHour + $hours > 22
        ) {
            throw new \InvalidArgumentException(
                "Booking must be between 08:00 and 22:00."
            );
        }

        $court = $this->courts[$courtId];

        $totalFee = 0.0;

        for (
            $hour = $startHour;
            $hour < $startHour + $hours;
            $hour++
        ) {

            if ($hour >= 17 && $hour < 22) {
                $totalFee += $court['peakRate'];
            } else {
                $totalFee += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}
