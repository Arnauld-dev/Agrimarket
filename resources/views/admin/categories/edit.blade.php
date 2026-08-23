<x-app-layout>
    <x-slot name="header"><div class="crud-header"><div><p class="dashboard-kicker">ADMINISTRATION</p><h2>Modifier {{ $category->name }}</h2></div></div></x-slot>
    <div class="crud-page"><div class="crud-panel"><form method="POST" action="{{ route('admin.categories.update', $category) }}">@include('admin.categories._form')</form></div></div>
</x-app-layout>
