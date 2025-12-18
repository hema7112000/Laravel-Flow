<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Professional;
use App\Models\Refund;
use App\Models\SupportTicket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return redirect()->route(Auth::user()->getDashboardRoute());
    }

    public function systemOverview(Request $request)
    {
        $dateRange = $this->getDateRange($request);
        $contextMode = Auth::user()->context_mode;

        $stats = $this->getStats($dateRange, $contextMode);
        $chartData = $this->getChartData($dateRange, $contextMode);

        return view('admin.dashboards.system-overview', compact('stats', 'chartData', 'dateRange'));
    }

    public function opsDashboard(Request $request)
    {
        $dateRange = $this->getDateRange($request);
        $contextMode = Auth::user()->context_mode;

        $stats = $this->getStats($dateRange, $contextMode);
        $chartData = $this->getChartData($dateRange, $contextMode);
        $recentBookings = Booking::with(['customer.user', 'professional.user', 'serviceCategory'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboards.ops-dashboard', compact('stats', 'chartData', 'recentBookings', 'dateRange'));
    }

    public function teamManagement(Request $request)
    {
        $dateRange = $this->getDateRange($request);
        $contextMode = Auth::user()->context_mode;

        $stats = $this->getStats($dateRange, $contextMode);
        $pendingKyc = Professional::where('kyc_status', 'pending')
            ->orWhere('kyc_status', 'in_review')
            ->with('user')
            ->take(10)
            ->get();

        $pendingRefunds = Refund::where('status', 'pending')
            ->with(['booking', 'payment'])
            ->take(10)
            ->get();

        return view('admin.dashboards.team-management', compact('stats', 'pendingKyc', 'pendingRefunds', 'dateRange'));
    }

    public function ticketQueue(Request $request)
    {
        $tickets = SupportTicket::with(['user', 'booking', 'assignedTo'])
            ->whereIn('status', ['open', 'in_progress', 'waiting_response'])
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")
            ->paginate(20);

        $ticketStats = [
            'open' => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'waiting' => SupportTicket::where('status', 'waiting_response')->count(),
            'urgent' => SupportTicket::where('priority', 'urgent')
                ->whereNotIn('status', ['resolved', 'closed'])
                ->count(),
        ];

        return view('admin.dashboards.ticket-queue', compact('tickets', 'ticketStats'));
    }

    public function toggleContextMode(Request $request)
    {
        $user = Auth::user();
        $newMode = $user->context_mode === 'seeker' ? 'provider' : 'seeker';
        $user->update(['context_mode' => $newMode]);

        return back()->with('success', 'Context switched to ' . ucfirst($newMode) . ' view.');
    }

    protected function getDateRange(Request $request): array
    {
        $range = $request->get('range', 'today');

        return match ($range) {
            'today' => [
                'start' => Carbon::today(),
                'end' => Carbon::today()->endOfDay(),
                'label' => 'Today',
            ],
            'yesterday' => [
                'start' => Carbon::yesterday(),
                'end' => Carbon::yesterday()->endOfDay(),
                'label' => 'Yesterday',
            ],
            'week' => [
                'start' => Carbon::now()->startOfWeek(),
                'end' => Carbon::now()->endOfWeek(),
                'label' => 'This Week',
            ],
            'month' => [
                'start' => Carbon::now()->startOfMonth(),
                'end' => Carbon::now()->endOfMonth(),
                'label' => 'This Month',
            ],
            'year' => [
                'start' => Carbon::now()->startOfYear(),
                'end' => Carbon::now()->endOfYear(),
                'label' => 'This Year',
            ],
            'custom' => [
                'start' => Carbon::parse($request->get('start_date', Carbon::today())),
                'end' => Carbon::parse($request->get('end_date', Carbon::today()))->endOfDay(),
                'label' => 'Custom',
            ],
            default => [
                'start' => Carbon::today(),
                'end' => Carbon::today()->endOfDay(),
                'label' => 'Today',
            ],
        };
    }

    protected function getStats(array $dateRange, string $contextMode): array
    {
        $bookingsQuery = Booking::whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
        $paymentsQuery = Payment::whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

        return [
            'active_bookings' => Booking::whereNotIn('status', ['completed', 'cancelled', 'payout_triggered'])->count(),
            'total_bookings' => (clone $bookingsQuery)->count(),
            'completed_bookings' => (clone $bookingsQuery)->where('status', 'completed')->count(),
            'cancelled_bookings' => (clone $bookingsQuery)->where('status', 'cancelled')->count(),
            'kyc_pending' => Professional::whereIn('kyc_status', ['pending', 'in_review'])->count(),
            'revenue_today' => Payment::whereDate('created_at', Carbon::today())
                ->where('status', 'completed')
                ->sum('amount'),
            'revenue_yesterday' => Payment::whereDate('created_at', Carbon::yesterday())
                ->where('status', 'completed')
                ->sum('amount'),
            'revenue_range' => (clone $paymentsQuery)->where('status', 'completed')->sum('amount'),
            'total_customers' => Customer::count(),
            'total_professionals' => Professional::count(),
            'sla_breaches' => 0,
        ];
    }

    protected function getChartData(array $dateRange, string $contextMode): array
    {
        $days = $dateRange['start']->diffInDays($dateRange['end']) + 1;
        $days = min($days, 30);

        $revenueData = [];
        $labels = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $dateRange['start']->copy()->addDays($i);
            $labels[] = $date->format('M d');
            $revenueData[] = Payment::whereDate('created_at', $date)
                ->where('status', 'completed')
                ->sum('amount');
        }

        $bookingsByStatus = Booking::selectRaw('status, COUNT(*) as count')
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'revenue' => [
                'labels' => $labels,
                'data' => $revenueData,
            ],
            'bookings_by_status' => [
                'completed' => $bookingsByStatus['completed'] ?? 0,
                'cancelled' => $bookingsByStatus['cancelled'] ?? 0,
                'active' => array_sum(array_filter($bookingsByStatus, fn($v, $k) => !in_array($k, ['completed', 'cancelled']), ARRAY_FILTER_USE_BOTH)),
            ],
        ];
    }
}
