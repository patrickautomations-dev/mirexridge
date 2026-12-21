<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        return view('dashboard', [
            'user' => $user,
            'stats' => [
                ['label' => 'Account Balance', 'value' => $user->balance ?? 0, 'color' => 'from-[#3b82f6] to-[#1d4ed8]', 'icon' => 'wallet'],
                ['label' => 'Total Profit', 'value' => $user->total_profit ?? 0, 'color' => 'from-[#10b981] to-[#059669]', 'icon' => 'profit'],
                ['label' => 'Total Deposits', 'value' => $user->total_deposits ?? 0, 'color' => 'from-[#f59e0b] to-[#d97706]', 'icon' => 'deposit'],
                ['label' => 'Total Withdrawals', 'value' => $user->total_withdrawals ?? 0, 'color' => 'from-[#ef4444] to-[#dc2626]', 'icon' => 'withdraw'],
            ],
            'performanceChart' => $this->buildPerformanceChart($user),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPerformanceChart(User $user): array
    {
        $transactions = $user->transactions()
            ->where('status', 'Approved')
            ->whereIn('type', ['deposit', 'withdraw', 'earnings'])
            ->orderBy('created_at')
            ->get(['type', 'amount', 'created_at']);

        $runningValue = 0.0;
        $valuesByDate = [];

        foreach ($transactions->groupBy(fn (Transaction $transaction): string => $transaction->created_at->toDateString()) as $date => $dayTransactions) {
            foreach ($dayTransactions as $transaction) {
                $amount = (float) $transaction->amount;
                $runningValue += match ($transaction->type) {
                    'deposit', 'earnings' => $amount,
                    'withdraw' => -$amount,
                    default => 0.0,
                };
            }

            $valuesByDate[] = ['date' => $date, 'value' => round($runningValue, 2)];
        }

        $today = now()->toDateString();

        if ($valuesByDate === []) {
            $valuesByDate[] = ['date' => $today, 'value' => 0.0];
        } elseif ($valuesByDate[array_key_last($valuesByDate)]['date'] !== $today) {
            $valuesByDate[] = [
                'date' => $today,
                'value' => $valuesByDate[array_key_last($valuesByDate)]['value'],
            ];
        }

        $values = array_column($valuesByDate, 'value');
        $minimumValue = min($values);
        $maximumValue = max($values);

        if ($minimumValue === $maximumValue) {
            $minimumValue -= 100.0;
            $maximumValue += 100.0;
        }

        $padding = ($maximumValue - $minimumValue) * 0.1;
        $minimumValue -= $padding;
        $maximumValue += $padding;
        $valueRange = $maximumValue - $minimumValue;

        $width = 800.0;
        $height = 260.0;
        $leftPadding = 52.0;
        $rightPadding = 18.0;
        $topPadding = 18.0;
        $bottomPadding = 30.0;
        $plotWidth = $width - $leftPadding - $rightPadding;
        $plotHeight = $height - $topPadding - $bottomPadding;
        $pointCount = count($valuesByDate);
        $denominator = max(1, $pointCount - 1);

        $chartPoints = [];

        foreach ($valuesByDate as $index => $point) {
            $x = $pointCount === 1
                ? $leftPadding + ($plotWidth / 2)
                : $leftPadding + ($index / $denominator) * $plotWidth;
            $y = $topPadding + (($maximumValue - $point['value']) / $valueRange) * $plotHeight;

            $chartPoints[] = [
                'date' => $point['date'],
                'value' => $point['value'],
                'label' => '$'.number_format($point['value'], 2),
                'x' => round($x, 2),
                'y' => round($y, 2),
            ];
        }

        $baselineY = $topPadding + $plotHeight;
        $linePath = $this->buildSmoothPath($chartPoints, $topPadding, $baselineY);

        $areaPath = $linePath
            .' L'.$chartPoints[array_key_last($chartPoints)]['x'].' '.$baselineY
            .' L'.$chartPoints[0]['x'].' '.$baselineY
            .' Z';

        $gridLines = [];

        for ($line = 0; $line <= 4; $line++) {
            $ratio = $line / 4;
            $gridLines[] = [
                'y' => round($topPadding + $ratio * $plotHeight, 2),
                'label' => '$'.number_format($maximumValue - $ratio * $valueRange, 0),
            ];
        }

        $xLabels = [];
        $labelIndexes = $pointCount === 1
            ? [0]
            : [0, intdiv($pointCount - 1, 2), $pointCount - 1];

        foreach (array_unique($labelIndexes) as $index) {
            $xLabels[] = [
                'x' => $chartPoints[$index]['x'],
                'y' => $height - 8,
                'label' => Carbon::parse($chartPoints[$index]['date'])->format('M j'),
                'anchor' => $index === 0 ? 'start' : ($index === $pointCount - 1 ? 'end' : 'middle'),
            ];
        }

        $startValue = $valuesByDate[0]['value'];
        $endValue = $valuesByDate[array_key_last($valuesByDate)]['value'];
        $change = round($endValue - $startValue, 2);
        $changePercent = $startValue > 0 ? round(($change / $startValue) * 100, 1) : 0.0;
        $isPositive = $change >= 0;

        return [
            'points' => $chartPoints,
            'linePath' => $linePath,
            'areaPath' => $areaPath,
            'gridLines' => $gridLines,
            'xLabels' => $xLabels,
            'start' => $startValue,
            'end' => $endValue,
            'change' => $change,
            'changePercent' => $changePercent,
            'isPositive' => $isPositive,
            'hasActivity' => $transactions->isNotEmpty(),
            'strokeColor' => $isPositive ? '#22c55e' : '#ef4444',
            'gradientTopColor' => $isPositive ? 'rgba(34,197,94,.32)' : 'rgba(239,68,68,.32)',
        ];
    }

    /**
     * @param  array<int, array{x: float, y: float}>  $chartPoints
     */
    private function buildSmoothPath(array $chartPoints, float $minimumY, float $maximumY, float $tension = 0.18): string
    {
        if ($chartPoints === []) {
            return '';
        }

        $path = 'M'.$chartPoints[0]['x'].' '.$chartPoints[0]['y'];
        $pointCount = count($chartPoints);

        for ($index = 0; $index < $pointCount - 1; $index++) {
            $previous = $chartPoints[max(0, $index - 1)];
            $current = $chartPoints[$index];
            $next = $chartPoints[$index + 1];
            $afterNext = $chartPoints[min($pointCount - 1, $index + 2)];

            $controlOneX = $current['x'] + ($next['x'] - $previous['x']) * $tension;
            $controlOneY = $current['y'] + ($next['y'] - $previous['y']) * $tension;
            $controlTwoX = $next['x'] - ($afterNext['x'] - $current['x']) * $tension;
            $controlTwoY = $next['y'] - ($afterNext['y'] - $current['y']) * $tension;

            $controlOneY = min(max($controlOneY, $minimumY), $maximumY);
            $controlTwoY = min(max($controlTwoY, $minimumY), $maximumY);

            $path .= ' C'.round($controlOneX, 2).' '.round($controlOneY, 2)
                .' '.round($controlTwoX, 2).' '.round($controlTwoY, 2)
                .' '.$next['x'].' '.$next['y'];
        }

        return $path;
    }
}
