<!DOCTYPE html>
<html>
<head>
    <title>Employees Table</title>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">

</head>
<body>

<h2 style="text-align:center;">Employees Data</h2>



<table id="example" class="display nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Name</th>
            <th>Position</th>
            <th>Office</th>
            <th>Age</th>
            <th>Start date</th>
            <th>Salary</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $e)
        <tr>
            <td>{{ $e->name }}</td>
            <td>{{ $e->position }}</td>
            <td>{{ $e->office }}</td>
            <td>{{ $e->age }}</td>
            <td>{{ $e->start_date }}</td>
            <td>{{ $e->salary }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>

<!-- Required for Excel/CSV/PDF buttons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.colVis.min.js"></script>

<script>
$(document).ready(function() {
    $('#example').DataTable({
        scrollX: true,
        dom: 'Bfrtip',
        buttons: [
            'copy',
            {
                extend: 'csv',
                title: 'employees'
            },
            {
                extend: 'excel',
                title: 'employees'
            },
            {
                extend: 'pdf',
                title: 'employees'
            },
            'print',
            'colvis'
        ]
    });
});
</script>

</body>
</html>
