<?php

namespace App\Imports;

use App\Models\DailyConcreteSale;
use App\Models\DailyReport;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;

class DailyConcreteSaleImport implements ToModel, WithHeadingRow
{

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
  public function model(array $row)
    {
        // Ensure row has date column
        if (empty($row['gzarsh_rozanh'])) {
            return null;
        }

        // Convert Jalali date to Gregorian
        $jalaliDate = trim($row['gzarsh_rozanh']); // e.g. "1404/07/10"
        $parts = explode('/', $jalaliDate);

        if (count($parts) !== 3) {
            return null; // invalid date format
        }

        [$jy, $jm, $jd] = $parts;

        if ((int)$jy < 1404 || (int)$jm < 1 || (int)$jm > 12 || (int)$jd < 1 || (int)$jd > 31) {
            return null; // invalid date range
        }

        [$gy, $gm, $gd] = CalendarUtils::toGregorian($jy, $jm, $jd);
        $gregorianDate = Carbon::create($gy, $gm, $gd)->startOfDay();

        // Ensure DailyReport exists
        $dailyReport = DailyReport::firstOrCreate(
            ['report_date' => $gregorianDate->toDateString()],
            ['day_of_week' => Jalalian::fromCarbon($gregorianDate)->format('%A')]
        );

        return new DailyConcreteSale([
            'daily_report_id' => $dailyReport->id,
            'user_id'         => $row['shnash_karbr'] ?? null,
            'customer_id'     => $row['shnash_mshtry'] ?? null,
            'product'         => $row['mhsol'] ?? null,
            'sale'            => $row['frosh'] ?? null,
        ]);
    }

}
