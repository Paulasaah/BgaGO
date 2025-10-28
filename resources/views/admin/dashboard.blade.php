<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Panel de Administración</h2>
    </x-slot>

    <div class="p-6">
        <p>Bienvenido, {{ Auth::user()->name }} 👋</p>
        <p>Este es tu panel de administrador.</p>
    </div>
</x-app-layout>
