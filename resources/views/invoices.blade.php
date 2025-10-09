<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Invoices') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full border border-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 border-b text-left">Email</th>
                            <th class="px-4 py-2 border-b text-left">Total (USD)</th>
                            <th class="px-4 py-2 border-b text-left">Sent At</th>
                            <th class="px-4 py-2 border-b text-left">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $i)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border-b">{{ $i->customer_email }}</td>
                                <td class="px-4 py-2 border-b">{{ number_format($i->total_usd, 2) }}</td>
                                <td class="px-4 py-2 border-b">{{ $i->sent_at }}</td>
                                <td class="px-4 py-2 border-b">
                                    <button 
                                        type="button"
                                        onclick="viewInvoice(`{!! addslashes($i->invoice_html) !!}`)"
                                        class="text-blue-600 hover:underline"
                                    >
                                        View HTML
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-2 text-center text-gray-500">No invoices found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $invoices->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewInvoice(html) {
            // Instead of alert (which can break for large HTML), use a new tab or modal
            const newWindow = window.open('', '_blank');
            newWindow.document.write(html);
            newWindow.document.close();
        }
    </script>
</x-app-layout>
