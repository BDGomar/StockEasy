<div class="credit-payment-container" style="padding-top: 20px;">
    <meta name="csrf-token" content="{{ csrf_token() }}">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

    <!-- Interface simple style Visual Basic -->
    <div class="main-container">
        <div class="header-section">
            <h3><i class="fas fa-credit-card"></i> Règlement des Crédits</h3>
                                </div>

        <!-- Formulaire de règlement -->
        <div id="paymentSection" class="payment-section" style="display: none; order: 1;">
            <h4>Règlement de la facture</h4>
            
            <form id="creditPaymentForm" method="POST" action="{{ route('credit-payment.process') }}">
                @csrf
                <input type="hidden" id="selectedInvoiceId" name="selected_invoice_id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="invoiceNumber">Numéro de facture :</label>
                        <input type="text" class="form-control" id="invoiceNumber" readonly>
                            </div>
                            <div class="form-group">
                        <label for="clientInfo">Client :</label>
                        <input type="text" class="form-control" id="clientInfo" readonly>
                            </div>
                        </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="totalAmount">Montant total :</label>
                        <input type="text" class="form-control" id="totalAmount" readonly>
                        </div>
                    <div class="form-group">
                        <label for="remainingAmount">Somme restante :</label>
                        <input type="text" class="form-control" id="remainingAmount" readonly>
                    </div>
                            </div>

                <div class="form-row">
                                    <div class="form-group">
                        <label for="paymentAmount">Montant à payer :</label>
                                            <input type="number" class="form-control" id="paymentAmount" name="payment_amount" 
                               step="0.01" min="0.01" required>
                                </div>
                            </div>

                            <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="confirmPayment" required>
                        <label for="confirmPayment">Je confirme les informations de règlement</label>
                                </div>
                            </div>

                <div class="button-group">
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">
                        <i class="fas fa-arrow-left"></i> Retour
                                </button>
                    <button type="submit" class="btn btn-primary" id="confirmPaymentBtn" disabled>
                                    <i class="fas fa-check"></i> Confirmer le règlement
                                </button>
                            </div>
                        </form>
        </div>

        <!-- Section de recherche -->
        <div class="search-section" style="order: 2;">
                                    <div class="form-group">
                <label for="clientName">Nom du client :</label>
                <input type="text" class="form-control" id="clientName" placeholder="Tapez le nom du client...">
            </div>
            <div class="search-info">
                <i class="fas fa-info-circle"></i> Les factures impayées s'affichent automatiquement
                                    </div>
                                </div>

        <!-- Liste des factures en tableau -->
        <div id="invoicesSection" class="invoices-section" style="display: none; order: 3;">
            <h4>Factures impayées</h4>
            <div class="table-container">
                <table class="invoices-table">
                    <thead>
                        <tr>
                            <th>Facture #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Payé</th>
                            <th>Restant</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="invoicesTableBody">
                        <!-- Les factures seront chargées ici -->
                    </tbody>
                </table>
                                    </div>
        </div>
    </div>
</div>


<!-- Le JavaScript est maintenant géré par dashboard-common.js -->

<style>
/* Style simple et clair comme Visual Basic */
.credit-payment-container {
    padding: 40px 20px 20px 20px;
    background-color: #f5f5f5;
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin-top: 20px;
}

.main-container {
    max-width: 1000px;
    margin: 0 auto;
    background: white;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
}

.header-section {
    background: #0078d4;
    color: white;
    padding: 15px 20px;
    border-bottom: 1px solid #005a9e;
}

.header-section h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}

.search-section, .invoices-section, .payment-section {
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.search-section {
    background: #f8f9fa;
}

.invoices-section h4, .payment-section h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 16px;
    font-weight: 600;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 3px;
    font-size: 14px;
    background: white;
}

.form-control:focus {
    border-color: #0078d4;
    outline: none;
    box-shadow: 0 0 0 2px rgba(0,120,212,0.2);
}

.form-control[readonly] {
    background-color: #f5f5f5;
    color: #666;
}

.search-info {
    background: #e3f2fd;
    padding: 10px;
    border-radius: 3px;
    font-size: 13px;
    color: #1976d2;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Tableau des factures */
.table-container {
    overflow-x: auto;
    border: 1px solid #ddd;
    border-radius: 3px;
}

.invoices-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.invoices-table th {
    background: #f5f5f5;
    color: #333;
    font-weight: 600;
    padding: 12px 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

.invoices-table td {
    padding: 10px 8px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.invoices-table tr:hover {
    background-color: #f8f9fa;
}

.invoices-table tr:last-child td {
    border-bottom: none;
}

/* Formulaire de paiement */
.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
}

.form-row .form-group {
    flex: 1;
    margin-bottom: 0;
}

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.checkbox-group input[type="checkbox"] {
    width: auto;
    margin: 0;
}

.checkbox-group label {
    margin: 0;
    font-weight: normal;
}

.button-group {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #e0e0e0;
}

.btn {
    padding: 10px 20px;
    border: 1px solid #ccc;
    border-radius: 3px;
    background: white;
    color: #333;
    cursor: pointer;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
    transition: all 0.2s;
}

.btn:hover {
    background: #f5f5f5;
}

.btn-primary {
    background: #0078d4;
    color: white;
    border-color: #0078d4;
}

.btn-primary:hover {
    background: #106ebe;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border-color: #6c757d;
}

.btn-secondary:hover {
    background: #5a6268;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

/* Responsive */
@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    
    .form-row .form-group {
        margin-bottom: 15px;
    }
    
    .button-group {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}

</style>