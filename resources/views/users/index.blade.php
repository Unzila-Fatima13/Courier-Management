<h2>User List</h2>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<a href="/users/create">+ Add User</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

@foreach($users as $user)
<tr>
    <td>{{ $user->id }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>
        <a href="/users/{{ $user->id }}/edit">Edit</a>

        <form action="/users/{{ $user->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Delete user?')">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</table>

{{ $users->links() }}