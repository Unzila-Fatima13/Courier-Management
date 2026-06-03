<h2>Edit User</h2>

@if($errors->any())
<ul style="color:red">
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
@endif

<form method="POST" action="/users/{{ $user->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $user->name }}"><br><br>
    <input type="email" name="email" value="{{ $user->email }}"><br><br>
    <input type="password" name="password" placeholder="New Password (optional)"><br><br>

    <button>Update</button>
</form>