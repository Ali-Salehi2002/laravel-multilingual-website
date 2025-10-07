<?php

namespace App\Imports;

use App\Models\DailyConcreteSale;
use App\Models\DailyCustomer;
use App\Models\DailyReport;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;

class DailyConcreteSaleImport implements ToModel, WithHeadingRow
{


    public function model(array $row)
    {
        // 1) Require a non-empty Jalali date in 'gzarsh_rozanh'
        if (empty($row['gzarsh_rozanh'])) {
            return null;
        }

        $jalaliDate = trim($row['gzarsh_rozanh']);
        $parts = explode('/', $jalaliDate);

        // 2) Must be format yyyy/mm/dd
        if (count($parts) !== 3) {
            return null;
        }

        [$jy, $jm, $jd] = $parts;

        // 3) Ensure numeric parts
        if (!ctype_digit($jy) || !ctype_digit($jm) || !ctype_digit($jd)) {
            return null;
        }

        $jy = (int)$jy;
        $jm = (int)$jm;
        $jd = (int)$jd;

        // 4) Basic range checks for month/day (Jalali month 1..12, day 1..31)
        if ($jm < 1 || $jm > 12 || $jd < 1 || $jd > 31) {
            return null;
        }

        // 5) Convert to Gregorian (guard against conversion errors)
        try {
            [$gy, $gm, $gd] = CalendarUtils::toGregorian($jy, $jm, $jd);
        } catch (\Throwable $e) {
            // conversion failed → invalid date
            return null;
        }

        if (!isset($gy, $gm, $gd) || !is_int($gy) || !is_int($gm) || !is_int($gd)) {
            return null;
        }

        $gregorianDate = Carbon::create($gy, $gm, $gd)->startOfDay();

        // 6) Ensure DailyReport exists for that exact date
        $dailyReport = DailyReport::firstOrCreate([
            'report_date' => $gregorianDate->toDateString(),
        ]);

        // 7) Validate customer existence in daily_customers
        $customerId = $row['shnash_mshtry'] ?? null;
        if (empty($customerId) || !DailyCustomer::where('id', $customerId)->exists()) {
            return null;
        }

        // 8) Get authenticated user (must be present)
        $userId = auth()->user()->id;
        if (!$userId) {
            return null; // no authenticated user — do not proceed
        }

        // 9) Prevent duplicate for same date + customer
        $already = DailyConcreteSale::where('daily_report_id', $dailyReport->id)
            ->where('customer_id', $customerId)
            ->exists();

        if ($already) {
            return null;
        }

        // 10) Normalize/validate sale value (optional: allow null if not numeric)
        $saleRaw = $row['frosh'] ?? null;
        if ($saleRaw !== null) {
            // remove common thousand separators & whitespace
            $saleNormalized = str_replace([',', ' '], ['', ''], (string)$saleRaw);
            $sale = is_numeric($saleNormalized) ? (float)$saleNormalized : null;
        } else {
            $sale = null;
        }

        // 11) Return new model instance (Maatwebsite/Excel expects model or null)
        return new DailyConcreteSale([
            'daily_report_id' => $dailyReport->id,
            'user_id'         => $userId,
            'customer_id'     => $customerId,
            'product'         => 'بتن',
            'sale'            => $sale,
        ]);
    }

}
