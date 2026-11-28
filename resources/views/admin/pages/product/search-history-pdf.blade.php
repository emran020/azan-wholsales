<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Search History</h2>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Key Word</th>
                <th>IP Address</th>
                <th>Country Name</th>
                <th>Browser Name</th>
                <th>Date & Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->search_word }}</td>
                    <td class="text-center">{{ $item->ip_address }}</td>
                    <td class="text-center">{{ $item->country_name }}</td>
                    <td class="text-center">{{ $item->browser_name }}</td>
                    <td class="text-center">{{ date('d/m/Y H:i a ', strtotime($item->created_at)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
