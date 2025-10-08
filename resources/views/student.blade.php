<x-layout>
    <x-slot:judul>{{$title}}</x-slot:judul>

    <style>
        *{
            color: white;
        }

        table, th, td {
            border: 2px solid white;
            padding: 8px;
            text-align: center;
        }
    </style>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Jenis Kelamin</th>
                <th>Kelas</th>
                <th>Email</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
            <tr>
                <td>{{$student['id']}}</td>
                <td>{{$student['name']}}</td>
                <td>{{$student['gender']}}</td>
                <td>{{$student['grade']}}</td>
                <td>{{$student['email']}}</td>
                <td>{{$student['address']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>