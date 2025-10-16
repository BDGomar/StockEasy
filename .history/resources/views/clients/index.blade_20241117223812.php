
<!DOCTYPE html>

<head></head>
<style>
    .client-table-container {
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }

    .client-table {
        margin-top: 20px;
        width: 100%;
        border-collapse: collapse;
        text-align: center;
    }

    .client-table th, .client-table td {
        border: 1px solid #ddd;
        padding: 12px;
    }

    .client-table th {
        background-color: #007bff;
        color: white;
    }

    .client-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .client-table tr:hover {
        background-color: #f1f1f1;
    }

    .table-header {
        background-color: #f1f1f1;
        padding: 10px;
        border-radius: 8px 8px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-header h1 {
        margin: 0;
        font-size: 24px;
    }

    .no-clients {
        padding: 20px;
        text-align: center;
        font-size: 18px;
        color: #777;
    }
</style>

<div class="container">
    <div class="client-table-container">
        <div class="table-header">
            <h1>Liste des Clients</h1>

        </div>
        @if($clients->isEmpty())
            <div class="no-clients">Aucun client trouvé.</div>
        @else
            <table class="table client-table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Téléphone</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                        <tr>
                            <td>{{ $client->name }}</td>
                            <td>{{ $client->phone }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

</html>
