<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        // 1) Total por estado (query builder: devuelve texto plano, sin casts)
        $byStatus = DB::table('service_requests')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statuses = collect(RequestStatus::cases())->map(fn (RequestStatus $s) => [
            'label' => $s->label(),
            'badge' => $s->badgeClasses(),
            'total' => (int) ($byStatus[$s->value] ?? 0),
        ]);

        // 2) Total por categoría (incluye las que tienen 0)
        $categories = Category::withCount('serviceRequests')->orderBy('name')->get();

        // 3) Volumen mensual de los últimos 6 meses
        $start = now()->startOfMonth()->subMonths(5);

        $monthly = DB::table('service_requests')
            ->selectRaw("to_char(created_at, 'YYYY-MM') as month, COUNT(*) as total")
            ->where('created_at', '>=', $start)
            ->groupBy('month')
            ->pluck('total', 'month');

        $months = collect(range(0, 5))->map(fn ($i) => $start->copy()->addMonths($i));

        return view('admin.dashboard', [
            'total'          => $statuses->sum('total'),
            'statuses'       => $statuses,
            'categories'     => $categories,
            'monthLabels'    => $months->map(fn ($m) => ucfirst($m->translatedFormat('M Y')))->all(),
            'monthValues'    => $months->map(fn ($m) => (int) ($monthly[$m->format('Y-m')] ?? 0))->all(),
        ]);
    }
}