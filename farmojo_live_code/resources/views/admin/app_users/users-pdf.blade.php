<html>
<head>
    <title>App Users</title>
    <style>
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:5px; font-size:12px; }
        th { background:#f2f2f2; }
    </style>
</head>
<body>
    <h3>App Users</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Profile Image</th><th>Mobile</th>
                <th>Mandal</th><th>District</th><th>State</th><th>Country</th>
                <th>Profession</th><th>Verified</th><th>Device Type</th><th>Status</th>
                <th>Farm Name</th><th>Farm Quantity</th><th>Size Unit</th><th>Crops</th>
                <th>Created At</th><th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->profile_image ? asset($user->profile_image) : '' }}</td>
                <td>{{ $user->country_code.$user->number }}</td>
                <td>{{ $user->mandal->name ?? '' }}</td>
                <td>{{ $user->district->name ?? '' }}</td>
                <td>{{ $user->state->name ?? '' }}</td>
                <td>{{ $user->country->name ?? '' }}</td>
                <td>{{ $user->profession->name ?? '' }}</td>
                <td>{{ $user->is_verified ? 'Yes' : 'No' }}</td>
                <td>{{ $user->device_type }}</td>
                <td>{{ $user->status }}</td>
                <td>{{ $user->form_name }}</td>
                <td>{{ $user->farm_quantity }}</td>
                <td>{{ $user->size_unit }}</td>
                <td>{{ $user->crop_names }}</td>
                <td>{{ $user->created_at }}</td>
                <td>{{ $user->updated_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
