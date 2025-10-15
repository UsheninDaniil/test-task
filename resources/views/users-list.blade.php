<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users List</title>
    <script
        src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css"/>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
</head>
<body>
<table id="users-table">
    <thead>
    <tr>
        <th>Name</th>
        <th>City</th>
        <th>Images count</th>
    </tr>
    </thead>
</table>


<script>
    $(document).ready(function () {
        $('#users-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/users/datatable',
            pageLength: 20,
            searching: false,
            columns: [
                {data: 'name', name: 'name', orderable: false},
                {data: 'name', name: 'city', orderable: false},
                {data: 'images_count', name: 'images_count', orderable: false},
            ]
        });
    });
</script>
</body>
</html>
