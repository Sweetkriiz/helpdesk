<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>HelpDesk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }

        a,
        button {
            padding: 7px 12px;
            text-decoration: none;
            cursor: pointer;
        }

        .success {
            background-color: #d4edda;
            padding: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h1>HelpDesk</h1>

    <h2>Solicitudes de soporte</h2>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif


    <a href="{{ route('requests.create') }}">
        Nueva solicitud
    </a>


    <h3>Filtrar por estado</h3>

    <form method="GET" action="{{ route('requests.index') }}">

        <select name="status">

            <option value="">
                Todos
            </option>

            <<option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                Pendiente
                </option>

                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                    En progreso
                </option>

                <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>
                    Resuelta
                </option>

        </select>

        <button type="submit">
            Filtrar
        </button>
        
        <a href="{{ route('requests.index') }}">
            Limpiar filtro
        </a>

    </form>


    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>

        </thead>


        <tbody>

            @forelse($supportRequests as $supportRequest)
                <tr>

                    <td>
                        {{ $supportRequest->id }}
                    </td>

                    <td>
                        {{ $supportRequest->title }}
                    </td>

                    <td>
                        {{ $supportRequest->category->name }}
                    </td>

                    <td>
                        {{ $supportRequest->status }}
                    </td>

                    <td>
                        {{ $supportRequest->created_at }}
                    </td>

                    <td>

                        <a href="{{ route('requests.edit', $supportRequest) }}">
                            Editar
                        </a>


                        <form action="{{ route('requests.destroy', $supportRequest) }}" method="POST"
                            style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Eliminar
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6">
                        No hay solicitudes registradas.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</body>

</html>
