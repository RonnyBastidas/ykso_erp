<?php

namespace App\Services;

use DateTime;

class RangoFechasService
{
    public function getRangoActual()
    {
        $year = $this->currentYear();
        $month = $this->currentMonth();
        $range = $this->getMonthRange($month);
        $fechaInicio = $this->fechaInicio($year, $range);
        $fechaFin = $this->fechaFin($year, $range);
        return ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin];
    }

    public function getTrimestre()
    {
        return (int) ceil($this->currentMonth() / 3);
    }

    //
    private function currentMonth(): int
    {
        return date('n');
    }

    private function currentYear(): int
    {
        return  date('Y');
    }

    private function getMonthRange(int $month): array
    {
        $quarter = (int) ceil($month / 3);

        $start = sprintf('%02d', ($quarter - 1) * 3 + 1);
        $end   = sprintf('%02d', $quarter * 3);

        return [$start, $end];
    }

    private function fechaInicio($year, $range)
    {
        $firstDay = new DateTime("{$year}-{$range[0]}-01");
        return $firstDay->format('Y-m-d');
    }

    private function fechaFin($year, $range)
    {
        $lastDay = new DateTime("{$year}-{$range[1]}-01");
        $lastDay->modify('last day of this month');
        return $lastDay->format('Y-m-d');
    }
}
