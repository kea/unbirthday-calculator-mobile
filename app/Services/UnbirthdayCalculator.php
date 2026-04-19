<?php

namespace App\Services;

use App\Models\Person;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class UnbirthdayCalculator
{
    /**
     * Calculate the number of unbirthdays from birth_date to today.
     * Unbirthdays = total days lived - number of birthdays (years completed).
     */
    public function calculate(CarbonInterface $birthDate): int
    {
        $today = Carbon::today();
        $totalDays = $birthDate->diffInDays($today);
        $birthdayCount = $birthDate->diffInYears($today);

        return (int) ($totalDays - $birthdayCount);
    }

    /**
     * Get the next interesting unbirthday milestones with their dates.
     *
     * @return Collection<int, array{number: int, date: CarbonInterface, type: string}>
     */
    public function getNextInteresting(CarbonInterface $birthDate, int $limit = 10): Collection
    {
        $currentUnbirthdays = $this->calculate($birthDate);
        $results = collect();

        $candidate = $currentUnbirthdays + 1;

        while ($results->count() < $limit) {
            if ($this->isInteresting($candidate)) {
                $date = $this->dateForUnbirthday($birthDate, $candidate);
                $results->push([
                    'number' => $candidate,
                    'date' => $date,
                    'type' => $this->getInterestingType($candidate),
                ]);
            }
            $candidate++;

            if ($candidate > $currentUnbirthdays + 100000) {
                break;
            }
        }

        return $results;
    }

    /**
     * Get next interesting unbirthdays across all given people.
     *
     * @param  Collection<int, Person>  $people
     * @return Collection<int, array{number: int, date: CarbonInterface, type: string, person: Person}>
     */
    public function getAllNextInteresting(Collection $people, int $limitPerPerson = 5): Collection
    {
        return $people->flatMap(function (Person $person) use ($limitPerPerson) {
            return $this->getNextInteresting($person->birth_date, $limitPerPerson)
                ->map(fn ($m) => [...$m, 'person' => $person]);
        })->sortBy(fn ($m) => $m['date']->timestamp)->values();
    }

    /**
     * Return the primary interesting type for a number.
     */
    public function getInterestingType(int $number): string
    {
        if ($this->isRepdigit($number)) {
            return 'repdigit';
        }
        if ($this->isSequence($number)) {
            return 'sequence';
        }
        if ($this->isPalindrome($number)) {
            return 'palindrome';
        }
        if ($this->isPowerOfTwo($number)) {
            return 'power_of_two';
        }
        if ($this->isPrime($number)) {
            return 'prime';
        }
        if ($this->isRound($number)) {
            return 'round';
        }

        return 'other';
    }

    /**
     * Determine if a number is "interesting".
     */
    public function isInteresting(int $number): bool
    {
        return $this->isPalindrome($number)
            || $this->isRepdigit($number)
            || $this->isRound($number)
            || $this->isSequence($number)
            || $this->isPowerOfTwo($number)
            || $this->isPrime($number);
    }

    public function isPalindrome(int $number): bool
    {
        $str = (string) $number;

        return strlen($str) >= 2 && $str === strrev($str);
    }

    public function isRepdigit(int $number): bool
    {
        $str = (string) $number;

        return strlen($str) >= 2 && preg_match('/^(\d)\1+$/', $str) === 1;
    }

    /**
     * Round numbers: multiples of 100, or ending in 000 or 500.
     */
    public function isRound(int $number): bool
    {
        if ($number < 100) {
            return false;
        }

        return $number % 100 === 0 || $number % 1000 === 500;
    }

    /**
     * Ascending or descending digit sequences of 3+ digits (e.g. 12345, 9876).
     */
    public function isSequence(int $number): bool
    {
        $digits = str_split((string) $number);

        if (count($digits) < 3) {
            return false;
        }

        $ascending = true;
        $descending = true;

        for ($i = 1; $i < count($digits); $i++) {
            if ((int) $digits[$i] !== (int) $digits[$i - 1] + 1) {
                $ascending = false;
            }
            if ((int) $digits[$i] !== (int) $digits[$i - 1] - 1) {
                $descending = false;
            }
        }

        return $ascending || $descending;
    }

    /**
     * Powers of 2, starting from 1024 (2^10) to avoid trivial small values.
     */
    public function isPowerOfTwo(int $number): bool
    {
        return $number >= 1024 && ($number & ($number - 1)) === 0;
    }

    /**
     * Prime numbers above 1000 (to avoid cluttering with small primes).
     */
    public function isPrime(int $number): bool
    {
        if ($number < 1000) {
            return false;
        }
        if ($number % 2 === 0) {
            return false;
        }
        for ($i = 3; $i <= (int) sqrt($number); $i += 2) {
            if ($number % $i === 0) {
                return false;
            }
        }

        return true;
    }

    /**
     * Calculate the date when a person will reach a specific unbirthday count.
     */
    private function dateForUnbirthday(CarbonInterface $birthDate, int $targetUnbirthdays): CarbonInterface
    {
        $estimateDays = $targetUnbirthdays;
        $date = Carbon::parse($birthDate)->addDays($estimateDays);

        for ($i = 0; $i < 10; $i++) {
            $totalDays = $birthDate->diffInDays($date);
            $birthdayCount = $birthDate->diffInYears($date);
            $currentUnbirthdays = (int) ($totalDays - $birthdayCount);

            if ($currentUnbirthdays === $targetUnbirthdays) {
                return $date;
            }

            $diff = $targetUnbirthdays - $currentUnbirthdays;
            $date = $date->addDays($diff);
        }

        return $date;
    }
}
