<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar solicitud</title>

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

    <h1>Editar solicitud</h1>

    <form
        action="{{ route('requests.update', $supportRequest) }}"
        method="POST"
    >

        @csrf
        @method('PUT')


        <div class="form-group">

            <label>Título</label>

            <input
                type="text"
                name="title"
                value="{{ old('title', $supportRequest->title) }}"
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
            >{{ old('description', $supportRequest->description) }}</textarea>

            @error('description')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

        </div>


        <div class="form-group">

            <label>Categoría</label>

            <select name="category_id">

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        {{ $supportRequest->category_id == $category->id ? 'selected' : '' }}
                    >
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

                <option
                    value="pending"
                    {{ $supportRequest->status == 'pending' ? 'selected' : '' }}
                >
                    Pendiente
                </option>

                <option
                    value="in_progress"
                    {{ $supportRequest->status == 'in_progress' ? 'selected' : '' }}
                >
                    En progreso
                </option>

                <option
                    value="resolved"
                    {{ $supportRequest->status == 'resolved' ? 'selected' : '' }}
                >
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
            Actualizar
        </button>

        <a href="{{ route('requests.index') }}">
            Cancelar
        </a>

    </form>

</body>

</html>
