






<h1>Listado de empleados</h1>


@if($employees->isEmpty())
    <p>No hay empleados que cumplan el criterio.</p>
@else
<table border="1">
    <caption>Total: {{ $employees->count() }}</caption>

    <tr>
        <th>ID</th>
        <th>Apellidos</th>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Fecha de contratación</th>
    </tr>

@foreach ($employees as $employee)
    <tr>
        <td>{{ $employee->emp_id}}</td>
        <td>{{ $employee->emp_lastname }}</td>
        <td>{{ $employee->emp_firstname }}</td>
        <td>{{ $employee->emp_birth_date->age }}</td>
        <td>{{ $employee->emp_hire_date->format('Y-m-d') }}</td>
</tr>
@endforeach
</table>
@endif