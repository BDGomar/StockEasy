@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des Fournisseurs</h1>
    @if($fournisseurs->isEmpty())
        <p>Aucun fournisseur trouvé.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Articles Fournis</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fournisseurs as $fournisseur)
                    <tr>
                        <td>{{ $fournisseur->name }}</td>
                        <td>
                            @foreach($fournisseur->products as $product)
                                {{ $product->product_name }}@if (!$loop->last), @endif
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
