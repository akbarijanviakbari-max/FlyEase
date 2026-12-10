@extends('Layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-[#E2DDD5] shadow-sm">
        <div>
            <h1 class="text-2xl font-serif font-black text-[#181216] tracking-tight">Financial Ledger & Transactions</h1>
            <p class="text-xs text-[#4B4348] mt-0.5">Real-time payment settlements, passenger refund processing, and audit reconciliation</p>
        </div>
    </div>

    <!-- Searching & Filtering Card -->
    <div class="admin-card p-6">
        <form action="{{ route('admin.payments') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1 relative">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-[#7A7177] text-xs"></i>
                <input type="text" name="query" value="{{ $search }}" placeholder="Search by PNR, transaction ID or passenger name..." 
                       class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl py-2.5 pl-10 pr-4 text-[#181216] placeholder:text-[#7A7177] text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all">
            </div>
            
            <div class="w-full md:w-52">
                <select name="status" class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl py-2.5 px-3 text-[#181216] text-xs focus:border-[#2D0A1E] focus:ring-1 focus:ring-[#2D0A1E] outline-none transition-all cursor-pointer">
                    <option value="">All Payment Statuses</option>
                    <option value="Paid" {{ $status === 'Paid' ? 'selected' : '' }}>Paid / Settled</option>
                    <option value="Pending" {{ $status === 'Pending' ? 'selected' : '' }}>Pending Clearance</option>
                    <option value="Failed" {{ $status === 'Failed' ? 'selected' : '' }}>Failed / Declined</option>
                    <option value="Refunded" {{ $status === 'Refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            <button type="submit" class="btn-crimson inline-flex items-center justify-center gap-2 px-6">
                <i class="bi bi-funnel"></i>
                <span>Filter Ledger</span>
            </button>
        </form>
    </div>

    <!-- Payments Ledger Table -->
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="py-4 px-6">Transaction ID</th>
                        <th class="py-4 px-6">PNR / Passenger</th>
                        <th class="py-4 px-6">Amount</th>
                        <th class="py-4 px-6">Method</th>
                        <th class="py-4 px-6">Date & Time</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                    <tr>
                        <td class="py-4 px-6 font-mono text-xs text-[#2D0A1E] font-bold uppercase">
                            {{ $tx->transaction_id }}
                        </td>
                        <td class="py-4 px-6">
                            @if($tx->booking)
                                <div class="font-bold text-[#181216] text-xs">{{ $tx->booking->passenger_name }}</div>
                                <div class="text-[11px] text-[#DA291C] font-bold font-mono mt-0.5">PNR: {{ $tx->booking->pnr_code }}</div>
                            @else
                                <div class="text-[#7A7177] italic text-xs">General / Direct Transaction</div>
                            @endif
                        </td>
                        <td class="py-4 px-6 font-mono text-[#181216] font-bold text-sm">
                            ₹{{ number_format($tx->amount, 2) }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md bg-[#F7F5F0] border border-[#E2DDD5] text-[#181216]">
                                {{ $tx->payment_method }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-[#4B4348] text-xs font-mono">
                            {{ \Carbon\Carbon::parse($tx->payment_date)->format('M d, Y H:i') }}
                        </td>
                        <td class="py-4 px-6 text-center">
                            <form action="{{ route('admin.payments.status', $tx->id) }}" method="POST" class="inline-flex justify-center">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="bg-white border border-[#E2DDD5] rounded-lg py-1 px-2.5 text-xs font-bold text-[#181216] outline-none transition cursor-pointer hover:border-[#2D0A1E]">
                                    <option value="Paid" class="text-[#065F46]" {{ $tx->payment_status === 'Paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="Pending" class="text-[#92400E]" {{ $tx->payment_status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Failed" class="text-[#991B1B]" {{ $tx->payment_status === 'Failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="Refunded" class="text-[#4B4348]" {{ $tx->payment_status === 'Refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-4 px-6 text-right">
                            @if($tx->refund_status !== 'Refunded')
                                <form action="{{ route('admin.payments.refund', $tx->id) }}" method="POST" onsubmit="return confirm('Confirm refund of ₹{{ number_format($tx->amount, 2) }} to this passenger?');">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] hover:bg-[#DA291C] hover:text-white text-xs font-bold rounded-lg transition-all shadow-xs">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        <span>Refund</span>
                                    </button>
                                </form>
                            @else
                                <span class="badge-neutral text-[10px]">
                                    Refunded
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-16 text-center text-[#7A7177] font-medium italic">
                            <i class="bi bi-receipt text-3xl block mb-2 opacity-40"></i>
                            No transaction ledger logs match your criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
        <div class="px-6 py-4 border-t border-[#EFECE6] bg-[#FAF8F5]">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
