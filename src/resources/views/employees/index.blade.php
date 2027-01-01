<h1>Listado de empleados</h1>

<ul>
@foreach ($employees as $employee)
    <li>
        Numero de empleado: {{ $employee->emp_id}}
        Usuario: {{ $employee->emp_firstname }} {{ $employee->emp_lastname }}<br>
    </li>
@endforeach
</ul>