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
    <div class="flex justify-center">
        <table class="table-auto border-collapse border border-gray-400 shadow-lg rounded-lg">
            <thead>
                <tr class="bg-gray-700 text-white">
                    <th class="border border-gray-400 px-4 py-2">No</th>
                    <th class="border border-gray-400 px-4 py-2">Name</th>
                    <th class="border border-gray-400 px-4 py-2">Class</th>
                    <th class="border border-gray-400 px-4 py-2">Email</th>
                    <th class="border border-gray-400 px-4 py-2">Address</th>
                    <th class="border border-gray-400 px-4 py-2">Gender</th>
                    <th class="border border-gray-400 px-4 py-2">birthday</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr class="hover:bg-gray-100">
                    <td class="border border-gray-400 px-4 py-2">{{$loop->iteration}}</td>
                    <td class="border border-gray-400 px-4 py-2">{{$student['name']}}</td>
                    <td class="border border-gray-400 px-4 py-2">{{$student->grade ->name}}</td>
                    <td class="border border-gray-400 px-4 py-2">{{$student['email']}}</td>
                    <td class="border border-gray-400 px-4 py-2">{{$student['address']}}</td>
                    <td class="border border-gray-400 px-4 py-2">{{$student['gender']}}</td>
                    <td class="border border-gray-400 px-4 py-2">{{$student['birthday']}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>