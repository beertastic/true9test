<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PayrollDateRequest;
use Illuminate\Support\Carbon;

class PayrollController extends Controller
{
    public function __invoke()
    {
        // Do something
    }
    public function payday_lookup(PayrollDateRequest $request)
    {
        $validated = $request->validated();

        $getPaymentDate = Carbon::create($validated['year'] . '-' . $validated['month'] . '-01')
            ->endOfMonth()
            ->previousWeekday()
            ->toDateString();

        $getPayrollDate = Carbon::parse($getPaymentDate)
            ->subWeekday(4)
            ->previousWeekday()
            ->toDateString();

        return response()->json([
            'status' => 'success',
            'payroll_date' => $getPayrollDate,
            'payment_date' => $getPaymentDate
        ]);
    }

}
