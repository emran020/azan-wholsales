<style>
    @media print {
        th {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>
<table style="width: 100%; border-collapse: collapse;">
    <h2 style="text-align: center;"> Supplier Payment Report </h2>
    <thead>
        <tr>
            <th style="width: 50px; background-color: #428BCA; color: white;">SL</th>
            <th style="width: 395px; background-color: #428BCA; color: white;">Supplier Name</th>
            <th style="width: 150px; background-color: #428BCA; color: white;">Payment Amount</th>
            <th style="width: 150px; background-color: #428BCA; color: white;">Payment Type</th>
            <th style="width: 150px; background-color: #428BCA; color: white;">Payment Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['supplier_payment'] as $key => $item)
            <tr>
                <td style="width: 50px; text-align: center; border: 1px solid #ddd;">{{ $key + 1 }}</td>
                <td style="width: 395px; text-align: center; border: 1px solid #ddd;">{{ $item->supplier->name }}</td>
                <td style="width: 150px; text-align: center; border: 1px solid #ddd;">{{ $item->amount }}</td>
                <td style="width: 150px; text-align: center; border: 1px solid #ddd;">{{ $item->paid_by }}</td>
                <td style="width: 150px; text-align: center; border: 1px solid #ddd;">{{ $item->date }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="2" style="text-align: center; border: 1px solid #ddd; font-weight: bold;">Total</td>
            <td style="width: 150px; text-align: center; border: 1px solid #ddd; font-weight: bold;">
                {{ $data['supplier_payment']->sum('amount') }}</td>
            <td style="width: 150px; border: 1px solid #ddd;"></td>
            <td style="width: 150px; border: 1px solid #ddd;"></td>
        </tr>
    </tbody>

</table>
<script>
    window.print();
</script>
