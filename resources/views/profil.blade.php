<x-layout>
  <x-slot:judul>{{$title}}</x-slot:judul>
  <style>
    *{
      color: azure
    }
  </style>
    <h1>Profil Saya</h1>
    <p>Nama: {{ $nama }}</p>
    <p>Kelas: {{ $kelas }}</p>
    <p>Sekolah: {{ $sekolah }}</p>
</x-layout>
