<?php

use App\Services\UnbirthdayCalculator;
use Carbon\Carbon;
use Carbon\CarbonInterface;

beforeEach(function () {
    $this->calculator = new UnbirthdayCalculator;
});

it('calculates unbirthdays correctly', function () {
    // Person born exactly 1 year ago today has 365 - 1 = 364 unbirthdays
    // (365 total days minus 1 birthday)
    $birthDate = Carbon::today()->subYear();
    $result = $this->calculator->calculate($birthDate);

    expect($result)->toBe(364);
});

it('calculates unbirthdays for multi-year span', function () {
    $birthDate = Carbon::today()->subYears(2);
    $totalDays = $birthDate->diffInDays(Carbon::today());
    $result = $this->calculator->calculate($birthDate);

    expect($result)->toBe((int) ($totalDays - 2));
});

it('returns zero for today birth date', function () {
    $birthDate = Carbon::today();
    $result = $this->calculator->calculate($birthDate);

    expect($result)->toBe(0);
});

it('detects palindromes', function () {
    expect($this->calculator->isPalindrome(121))->toBeTrue();
    expect($this->calculator->isPalindrome(1221))->toBeTrue();
    expect($this->calculator->isPalindrome(11))->toBeTrue();
    expect($this->calculator->isPalindrome(123))->toBeFalse();
    expect($this->calculator->isPalindrome(5))->toBeFalse();
});

it('detects repdigits', function () {
    expect($this->calculator->isRepdigit(11))->toBeTrue();
    expect($this->calculator->isRepdigit(111))->toBeTrue();
    expect($this->calculator->isRepdigit(9999))->toBeTrue();
    expect($this->calculator->isRepdigit(12))->toBeFalse();
    expect($this->calculator->isRepdigit(5))->toBeFalse();
});

it('detects round numbers', function () {
    expect($this->calculator->isRound(100))->toBeTrue();
    expect($this->calculator->isRound(500))->toBeTrue();
    expect($this->calculator->isRound(1000))->toBeTrue();
    expect($this->calculator->isRound(1500))->toBeTrue();
    expect($this->calculator->isRound(2500))->toBeTrue();
    expect($this->calculator->isRound(50))->toBeFalse();
    expect($this->calculator->isRound(123))->toBeFalse();
});

it('identifies interesting numbers', function () {
    expect($this->calculator->isInteresting(100))->toBeTrue();
    expect($this->calculator->isInteresting(121))->toBeTrue();
    expect($this->calculator->isInteresting(111))->toBeTrue();
    expect($this->calculator->isInteresting(1500))->toBeTrue();
    expect($this->calculator->isInteresting(123))->toBeTrue(); // ascending sequence
    expect($this->calculator->isInteresting(98765))->toBeTrue(); // descending sequence
    expect($this->calculator->isInteresting(16384))->toBeTrue(); // 2^14
    expect($this->calculator->isInteresting(9999))->toBeTrue(); // repdigit
    expect($this->calculator->isInteresting(127))->toBeFalse(); // not interesting
});

it('detects sequences', function () {
    expect($this->calculator->isSequence(123))->toBeTrue();
    expect($this->calculator->isSequence(12345))->toBeTrue();
    expect($this->calculator->isSequence(9876))->toBeTrue();
    expect($this->calculator->isSequence(321))->toBeTrue();
    expect($this->calculator->isSequence(124))->toBeFalse();
    expect($this->calculator->isSequence(12))->toBeFalse(); // too short
});

it('detects powers of two', function () {
    expect($this->calculator->isPowerOfTwo(1024))->toBeTrue();
    expect($this->calculator->isPowerOfTwo(2048))->toBeTrue();
    expect($this->calculator->isPowerOfTwo(16384))->toBeTrue();
    expect($this->calculator->isPowerOfTwo(512))->toBeFalse(); // below threshold
    expect($this->calculator->isPowerOfTwo(1000))->toBeFalse();
});

it('detects primes above 1000', function () {
    expect($this->calculator->isPrime(1009))->toBeTrue();
    expect($this->calculator->isPrime(13099))->toBeTrue();
    expect($this->calculator->isPrime(1000))->toBeFalse(); // not prime
    expect($this->calculator->isPrime(997))->toBeFalse(); // below threshold
    expect($this->calculator->isPrime(1001))->toBeFalse(); // 7×11×13
});

it('returns next interesting unbirthdays with type', function () {
    $birthDate = Carbon::today()->subDays(100);
    $results = $this->calculator->getNextInteresting($birthDate, 3);

    expect($results)->toHaveCount(3);
    expect($results->first()['number'])->toBeGreaterThan(
        $this->calculator->calculate($birthDate)
    );
    expect($results->first()['date'])->toBeInstanceOf(CarbonInterface::class);
    expect($results->first())->toHaveKey('type');
    expect($results->first()['type'])->toBeString();
});
