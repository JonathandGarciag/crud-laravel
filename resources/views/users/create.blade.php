<!doctype html>
<title>Crear usuario</title>
<h1>Crear usuario</h1>

@if($errors->any())
  <div style="color:red">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif

<form method="POST" action="{{ route('users.store') }}">
  @csrf
  <label>Nombre</label>
  <input name="name" value="{{ old('name') }}" required>

  <label>Edad</label>
  <input name="age" type="number" value="{{ old('age') }}" required>

  <label>Email</label>
  <input name="email" type="email" value="{{ old('email') }}" required>

  <label>Contraseña</label>
  <input name="password" type="password" required>

  <label>Confirmar contraseña</label>
  <input name="password_confirmation" type="password" required>

  <label>Room (número)</label>
  <input name="room" type="number" value="{{ old('room') }}">

  <label>Floor (texto)</label>
  <input name="floor" value="{{ old('floor') }}">

  <button type="submit">Guardar</button>
  <a href="{{ route('users.index') }}">Volver</a>
</form>
