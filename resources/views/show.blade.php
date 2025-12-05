<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">👨‍🎓 Detalles del Estudiante</h1>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $student->nombre }} {{ $student->apellido }}</h5>
                <p class="card-text"><strong>Cédula:</strong> {{ $student->cedula }}</p>
                <p class="card-text"><strong>Email:</strong> {{ $student->email }}</p>
                <p class="card-text"><strong>Teléfono:</strong> {{ $student->telefono }}</p>
                <p class="card-text"><strong>Carrera:</strong> {{ $student->carrera }}</p>
                <p class="card-text"><strong>Registrado:</strong> {{ $student->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Editar</a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</body>
</html>