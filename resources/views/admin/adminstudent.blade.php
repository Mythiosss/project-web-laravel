<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- CARD CONTAINER + SEARCH + ADD BUTTON + TABLE --}}
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-2xl border border-default">
        {{-- Top bar: Search + Add Student --}}
        <div class="p-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            {{-- Search --}}
            <label for="student-search" class="sr-only">Search</label>
            <div class="relative w-full sm:max-w-xs">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-white/70" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                <input
                    type="text"
                    id="student-search"
                    class="block w-full ps-9 pe-3 py-2 bg-neutral-secondary-medium border border-default-medium text-white text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-white/50"
                    placeholder="Search students..."
                >
            </div>

            {{-- Add Student button (green) --}}
            <button
                type="button"
                data-modal-target="addStudentModal"
                data-modal-toggle="addStudentModal"
                class="inline-flex items-center justify-center gap-2 text-sm font-medium rounded-base px-4 py-2
                       bg-emerald-600 text-white border border-emerald-600 shadow-xs
                       hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200"
            >
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M12 5v14M5 12h14"/>
                </svg>
                Add Student
            </button>
        </div>

        {{-- TABLE --}}
        <table class="w-full text-sm text-left rtl:text-right text-white">
            <thead class="bg-neutral-secondary-medium border-y border-default-medium">
                <tr>
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Name</th>
                    <th class="px-6 py-3 font-medium">Class</th>
                    <th class="px-6 py-3 font-medium">Email</th>
                    <th class="px-6 py-3 font-medium">Address</th>
                    <th class="px-6 py-3 font-medium">Gender</th>
                    <th class="px-6 py-3 font-medium">Birthday</th>
                    <th class="px-6 py-3 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium/70">
                        <td class="px-6 py-4">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-6 py-4 font-medium whitespace-nowrap">
                            {{ $student->name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $student->classroom->name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $student->email }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $student->address }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $student->gender }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $student->birthday }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <button type="button" 
                                    data-modal-target="editStudentModal-{{ $student->id }}" 
                                    data-modal-toggle="editStudentModal-{{ $student->id }}"
                                    class="inline-flex items-center gap-1 rounded-base border border-default bg-neutral-primary-soft px-3 py-1 text-xs font-medium text-white hover:bg-neutral-secondary-soft">
                                    Edit
                                </button>
                                <button type="button"
                                    data-modal-target="deleteStudentModal-{{ $student->id }}"
                                    data-modal-toggle="deleteStudentModal-{{ $student->id }}"
                                    class="inline-flex items-center gap-1 rounded-base border border-default bg-red-600 px-3 py-1 text-xs font-medium text-white hover:bg-red-700">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>

                    {{-- EDIT STUDENT MODAL --}}
                    <x-admin.modal id="editStudentModal-{{ $student->id }}" title="Edit Student">
                        <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-4">
                                <label for="edit_name_{{ $student->id }}" class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" name="name" id="edit_name_{{ $student->id }}" value="{{ $student->name }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('name')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="edit_classroom_id_{{ $student->id }}" class="block text-sm font-medium text-gray-700">Classroom</label>
                                <select name="classroom_id" id="edit_classroom_id_{{ $student->id }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Classroom</option>
                                    @foreach($classrooms as $classroom)
                                        <option value="{{ $classroom->id }}" {{ $student->classroom_id == $classroom->id ? 'selected' : '' }}>
                                            {{ $classroom->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('classroom_id')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="edit_email_{{ $student->id }}" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email" id="edit_email_{{ $student->id }}" value="{{ $student->email }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('email')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="edit_address_{{ $student->id }}" class="block text-sm font-medium text-gray-700">Address</label>
                                <textarea name="address" id="edit_address_{{ $student->id }}" rows="3" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $student->address }}</textarea>
                                @error('address')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="edit_gender_{{ $student->id }}" class="block text-sm font-medium text-gray-700">Gender</label>
                                <select name="gender" id="edit_gender_{{ $student->id }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                                @error('gender')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="edit_birthday_{{ $student->id }}" class="block text-sm font-medium text-gray-700">Birthday</label>
                                <input type="date" name="birthday" id="edit_birthday_{{ $student->id }}" value="{{ $student->birthday }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('birthday')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end gap-2">
                                <button type="button" data-modal-hide="editStudentModal-{{ $student->id }}"
                                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Update Student
                                </button>
                            </div>
                        </form>
                    </x-admin.modal>

                    {{-- DELETE STUDENT MODAL --}}
                    <x-admin.modal id="deleteStudentModal-{{ $student->id }}" title="Delete Student">
                        <div class="p-4">
                            <p class="text-gray-700 mb-4">
                                Are you sure you want to delete <strong>{{ $student->name }}</strong>?
                            </p>
                            <p class="text-sm text-gray-500 mb-6">This action cannot be undone.</p>
                            
                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                
                                <div class="flex justify-end gap-2">
                                    <button type="button" data-modal-hide="deleteStudentModal-{{ $student->id }}"
                                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                        Yes, Delete
                                    </button>
                                </div>
                            </form>
                        </div>
                    </x-admin.modal>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ADD STUDENT MODAL --}}
    <x-admin.modal id="addStudentModal" title="Add New Student">
        <form action="{{ route('admin.students.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="classroom_id" class="block text-sm font-medium text-gray-700">Classroom</label>
                <select name="classroom_id" id="classroom_id" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select Classroom</option>
                    @foreach($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" {{ old('classroom_id') == $classroom->id ? 'selected' : '' }}>
                            {{ $classroom->name }}
                        </option>
                    @endforeach
                </select>
                @error('classroom_id')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea name="address" id="address" rows="3" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('address') }}</textarea>
                @error('address')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                <select name="gender" id="gender" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="birthday" class="block text-sm font-medium text-gray-700">Birthday</label>
                <input type="date" name="birthday" id="birthday" value="{{ old('birthday') }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('birthday')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" data-modal-hide="addStudentModal"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Cancel
                </button>
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Save Student
                </button>
            </div>
        </form>
    </x-admin.modal>
</x-admin.layout>

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
