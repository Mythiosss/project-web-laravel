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
                <th>Nama Pelajaran</th>
                <th>Deskripsi Pelajaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subjects as $subject)
            <tr>
                <td>{{$subject['id']}}</td>
                <td>{{$subject['subject']}}</td>
                <td>{{$subject['desc']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>