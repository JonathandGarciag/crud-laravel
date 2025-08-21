<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
</head>
<body>
    <h1>Listado de Usuarios</h1>

    {{-- Mensaje flash --}}
    @if(session('ok'))
        <div style="color: green; font-weight: bold;">
            {{ session('ok') }}
        </div>
    @endif

    <a href="{{ route('users.create') }}">+ Nuevo Usuario</a>

    <table border="1" cellpadding="6" cellspacing="0" style="margin-top:10px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Email</th>
                <th>Room</th>
                <th>Floor</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->age }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->room }}</td>
                    <td>{{ $u->floor }}</td>
                    <td>
                        <a href="{{ route('users.edit',$u) }}">Editar</a>

                        <form action="{{ route('users.destroy',$u) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar usuario?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No hay usuarios</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Links de paginación --}}
    <div style="margin-top: 10px;">
        {{ $users->links() }}
    </div>
</body>
</html>
