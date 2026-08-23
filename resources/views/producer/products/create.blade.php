<x-app-layout>
    <x-slot name="header"><div class="crud-header"><div><p class="dashboard-kicker">NOUVELLE OFFRE</p><h2>Ajouter un produit</h2></div></div></x-slot>
    <div class="crud-page"><div class="crud-panel"><form method="POST" action="{{ route('producer.products.store') }}" enctype="multipart/form-data">@include('producer.products._form', ['product' => new \App\Models\Product()])</form></div></div>
</x-app-layout>
