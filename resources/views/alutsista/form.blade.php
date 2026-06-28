<x-app-layout>
    <x-slot name="header">
        {{ $action == 'create' ? 'Tambah Data Alutsista Baru' : 'Edit Data Alutsista: ' . $alutsista->alt_nama }}
    </x-slot>

    <div class="py-4">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <!-- Tentukan URL dan Method berdasarkan Aksi -->
                @if ($action == 'create')
                    <!-- Form untuk Tambah Data, menggunakan method POST dan mengarah ke Controller@store -->
                    <form method="POST" action="{{ route('alutsista.store') }}">
                @else
                    <!-- Form untuk Edit Data, menggunakan method PUT dan mengarah ke Controller@update -->
                    <form method="POST" action="{{ route('alutsista.update', $alutsista->alt_nomor) }}">
                    @method('PUT