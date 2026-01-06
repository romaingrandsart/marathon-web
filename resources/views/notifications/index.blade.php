<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Notifications</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.3/dist/tailwind.min.css">
</head>
<body class="p-6">
<h1 class="text-2xl font-bold mb-4">Toutes les notifications</h1>

<table class="min-w-full border border-gray-300">
    <thead>
    <tr class="bg-gray-200">
        <th class="border px-4 py-2">ID</th>
        <th class="border px-4 py-2">Type</th>
        <th class="border px-4 py-2">Notifiable Type</th>
        <th class="border px-4 py-2">Notifiable ID</th>
        <th class="border px-4 py-2">Data</th>
        <th class="border px-4 py-2">Read At</th>
        <th class="border px-4 py-2">Created At</th>
        <th class="border px-4 py-2">Updated At</th>
    </tr>
    </thead>
    <tbody>
    @foreach($notifications as $notification)
        <tr>
            <td class="border px-4 py-2">{{ $notification->id }}</td>
            <td class="border px-4 py-2">{{ $notification->type }}</td>
            <td class="border px-4 py-2">{{ $notification->notifiable_type }}</td>
            <td class="border px-4 py-2">{{ $notification->notifiable_id }}</td>
            <td class="border px-4 py-2"><pre>{{ $notification->data }}</pre></td>
            <td class="border px-4 py-2">{{ $notification->read_at }}</td>
            <td class="border px-4 py-2">{{ $notification->created_at }}</td>
            <td class="border px-4 py-2">{{ $notification->updated_at }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
