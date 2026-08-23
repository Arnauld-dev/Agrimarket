<x-app-layout>
    <x-slot name="header"><div class="crud-header"><div><p class="dashboard-kicker">MODIFIER L’OFFRE</p><h2>{{ $product->name }}</h2></div></div></x-slot>
    <div class="crud-page"><div class="crud-panel"><form method="POST" action="{{ route('producer.products.update', $product) }}" enctype="multipart/form-data">@include('producer.products._form')</form></div></div>
</x-app-layout>
