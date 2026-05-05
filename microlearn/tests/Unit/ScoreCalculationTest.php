<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ScoreCalculationTest extends TestCase
{
    public function test_percentage_calculation()
    {
        $score = 8;
        $total = 10;

        $percentage = ($score / $total) * 100;

        $this->assertEquals(80, $percentage);
    }

    public function test_zero_total_returns_zero()
    {
        $score = 0;
        $total = 0;

        $percentage = $total > 0
            ? ($score / $total) * 100
            : 0;

        $this->assertEquals(0, $percentage);
    }

    public function test_average_percentage_multiple_attempts()
    {
        $attempts = [
            ['score' => 8, 'total' => 10],
            ['score' => 6, 'total' => 10],
            ['score' => 9, 'total' => 10],
        ];

        $totalScore = collect($attempts)->sum('score');
        $totalQuestions = collect($attempts)->sum('total');

        $average = round(($totalScore / $totalQuestions) * 100, 1);

        $this->assertEquals(76.7, $average);
    }
}
