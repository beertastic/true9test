<?php

test('year and month return valid data', function () {
    $response = $this->postJson('/api/v1/payday_lookup', [
        'year' => 2025,
        'month' => 7
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'status' => 'success',
            'payroll_date' => '2025-07-23', // 4 weekdays before payment is expected
            'payment_date' => '2025-07-30'  // 2nd to last weekday of month
        ]);;
});
