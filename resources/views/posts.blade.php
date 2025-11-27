<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista Post</title>
  
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="mb-6 px-4">
  <form method="GET" action="{{ route('posts.index') }}" class="flex items-center gap-3">
    <label for="user_id" class="text-sm font-medium text-gray-700">Filtra per autore:</label>
    <select name="user_id" id="user_id" 
            class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring focus:ring-blue-300"
            onchange="this.form.submit()">
            
      <option value="">-- Tutti gli autori --</option>
      @foreach($users as $user)
        <option value="{{ $user->id }}" {{ $userId == $user->id ? 'selected' : '' }}>
          {{ $user->name }}
        </option>
      @endforeach
    </select>
  </form>
</div>

<div class="container mx-auto px-4">
  <h1 class="text-2xl font-semibold mb-6">Elenco dei Post</h1>

  <div class="overflow-x-auto bg-white shadow rounded-lg">
    <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
      <thead class="bg-gray-800 text-white">
        <tr>
          <th class="px-4 py-2 text-left text-sm font-medium">ID</th>
          <th class="px-4 py-2 text-left text-sm font-medium">Titolo</th>
          <th class="px-4 py-2 text-left text-sm font-medium">Descrizione</th>
          <th class="px-4 py-2 text-left text-sm font-medium">Autore</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        @foreach($posts as $post)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 text-sm text-gray-700">{{ $post->id }}</td>
            <td class="px-4 py-2 text-sm text-gray-700">{{ $post->title }}</td>
            <td class="px-4 py-2 text-sm text-gray-700">{{ $post->content }}</td>
            <td class="px-4 py-2 text-sm text-gray-700">{{ $post->user->name }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
