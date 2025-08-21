<!doctype html>
<title>Usuario #{{ $user->id }}</title>
<h1>Detalle Usuario #{{ $user->id }}</h1>

<ul>
  <li><strong>Nombre:</strong> {{ $user->name }}</li>
  <li><strong>Edad:</strong> {{ $user->age }}</li>
  <li><strong>Email:</strong> {{ $user->email }}</li>
  <li><strong>Room:</strong> {{ $user->room }}</li>
  <li><strong>Floor:</strong> {{ $user->floor }}</li>
  <li><strong>Creado:</strong> {{ $user->created_at }}</li>
</ul>

<a href="{{ route('users.edit',$user) }}">Editar</a>
<form action="{{ route('users.destroy',$user) }}" method="POST" style="display:inline">
  @csrf @method('DELETE')
  <button onclick="return confirm('¿Eliminar?')" type="submit">Eliminar</button>
</form>
<a href="{{ route('users.index') }}">Volver</a>
