<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva solicitud</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        button,
        a {
            padding: 8px 12px;
            text-decoration: none;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

    <h1>Nueva solicitud</h1>

    <form action="{{ route('requests.store') }}" method="POST">

        @csrf

        <div class="form-group">

            <label>Título</label>

            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
            >

            @error('title')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

        </div>


        <div class="form-group">

            <label>Descripción</label>

            <textarea
                name="description"
                rows="5"
            >{{ old('description') }}</textarea>

            @error('description')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

        </div>


        <div class="form-group">

            <label>Categoría</label>

            <select name="category_id">

                <option value="">
                    Seleccione una categoría
                </option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>

            @error('category_id')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

        </div>


        <div class="form-group">

            <label>Estado</label>

            <select name="status">

                <option value="">
                    Seleccione un estado
                </option>

                <option value="pending">
                    Pendiente
                </option>

                <option value="in_progress">
                    En progreso
                </option>

                <option value="resolved">
                    Resuelta
                </option>

            </select>

            @error('status')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

        </div>


        <button type="submit">
            Guardar
        </button>

        <a href="{{ route('requests.index') }}">
            Cancelar
        </a>

    </form>

</body>

</html>
