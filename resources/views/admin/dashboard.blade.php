{{-- resources/views/admin/dashboard.blade.php --}}
<x-admin.layout>
  <x-slot:judul>{{ $title ?? 'Dashboard' }}</x-slot:judul>
  <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
            </div>
        </div>
    </section>
</x-admin.layout>
