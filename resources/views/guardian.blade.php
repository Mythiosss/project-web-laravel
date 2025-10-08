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
                <th>Pekerjaan</th>
                <th>No HP</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($guardians as $guardian)
            <tr>
                <td>{{$guardian['id']}}</td>
                <td>{{$guardian['name']}}</td>
                <td>{{$guardian['job']}}</td>
                <td>{{$guardian['phone']}}</td>
                <td>{{$guardian['email']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>