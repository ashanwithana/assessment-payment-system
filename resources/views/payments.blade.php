<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Processed Payments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full border border-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 border-b text-left">Customer Name</th>
                            <th class="px-4 py-2 border-b text-left">Payment Date</th>
                            <th class="px-4 py-2 border-b text-left">Ref</th>
                            <th class="px-4 py-2 border-b text-left">Amount</th>
                            <th class="px-4 py-2 border-b text-left">Currency</th>
                            <th class="px-4 py-2 border-b text-left">USD</th>
                            <th class="px-4 py-2 border-b text-left">Processed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $p)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border-b">{{ $p->customer->name }}</td>
                                <td class="px-4 py-2 border-b">{{ $p->date_time }}</td>
                                <td class="px-4 py-2 border-b">{{ $p->reference_no}}</td>
                                <td class="px-4 py-2 border-b">{{ $p->amount }}</td>
                                <td class="px-4 py-2 border-b">{{ $p->currency }}</td>
                                <td class="px-4 py-2 border-b">{{ number_format($p->amount_usd, 2) }}</td>
                                <td class="px-4 py-2 border-b">
                                    @if($p->processed)
                                        <span class="text-green-600 font-medium">Yes</span>
                                    @else
                                        <span class="text-red-600 font-medium">No</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-2 text-center text-gray-500">
                                    No payments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
