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
                <th>Nama</th>
                <th>Mata Pelajaran</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($teachers as $teacher)
            <tr>
                <td>{{$teacher['id']}}</td>
                <td>{{$teacher['name']}}</td>
                <td>{{$teacher->subject->subject}}</td>
                <td>{{$teacher['phone']}}</td>
                <td>{{$teacher['email']}}</td>
                <td>{{$teacher['address']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>