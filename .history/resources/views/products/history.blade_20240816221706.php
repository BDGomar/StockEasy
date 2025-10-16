<!-- resources/views/histories/index.blade.php -->

@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Historiques</h1>

        @if($histories->isEmpty())
            <p>Aucun historique trouvé.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom du Produit</th>
                        <th>Type</th>
                        <th>Quantité</th>
                        <th>Utilisateur</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($histories as $history)
                        <tr>
                            <td>{{ $history->product_name }}</td>
                            <td>{{ $history->type }}</td>
                            <td>{{ $history->quantity }}</td>
                            <td>{{ $history->user_name }}</td>
                            <td>{{ $history->created_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
