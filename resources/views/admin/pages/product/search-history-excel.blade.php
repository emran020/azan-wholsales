<h2>Search History</h2>
<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Key Word</th>
            <th>IP Address</th>
            <th>Country Name</th>
            <th>Browser Name</th>
            <th>Date and Time</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->search_word }}</td>
                <td>{{ $item->ip_address }}</td>
                <td>{{ $item->country_name }}</td>
                <td>{{ $item->browser_name }}</td>
                <td>{{ date('d/m/Y H:i a ', strtotime($item->created_at)) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
