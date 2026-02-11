@extends('layouts.app')

@section('title', 'Finaliser la commande')

@section('content')
<section class="checkout-section">
    <div class="container">
        <h1 class="page-title">Finaliser votre commande</h1>

        <div class="checkout-content">
            <div class="checkout-form">
                <form action="{{ route('payment.checkout') }}" method="POST">
                    @csrf

                    <div class="form-section">
                        <h2>Informations personnelles</h2>
                        
                        <div class="form-group">
                            <label for="customer_name">Nom complet *</label>
                            <input type="text" id="customer_name" name="customer_name" required>
                            @error('customer_name')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="customer_email">Email *</label>
                            <input type="email" id="customer_email" name="customer_email" required>
                            @error('customer_email')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="customer_phone">Téléphone</label>
                            <input type="tel" id="customer_phone" name="customer_phone">
                        </div>
                    </div>

                    <div class="form-section">
                        <h2>Adresse de livraison</h2>
                        
                        <div class="form-group">
                            <label for="shipping_address">Adresse *</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3" required></textarea>
                            @error('shipping_address')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">Ville *</label>
                                <input type="text" id="city" name="city" required>
                                @error('city')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="postal_code">Code postal *</label>
                                <input type="text" id="postal_code" name="postal_code" required>
                                @error('postal_code')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="country">Pays *</label>
                            <select id="country" name="country" required>
                                <option value="France">France</option>
                                <option value="Belgique">Belgique</option>
                                <option value="Suisse">Suisse</option>
                                <option value="Luxembourg">Luxembourg</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-large">
                        Procéder au paiement
                    </button>
                </form>
            </div>

            <div class="checkout-summary">
                <h2>Récapitulatif</h2>
                
                <div class="summary-items">
                    @foreach($cart as $item)
                    <div class="summary-item">
                        <div class="summary-item-info">
                            <p>{{ $item['name'] }}</p>
                            <p class="summary-item-qty">x{{ $item['quantity'] }}</p>
                        </div>
                        <p>{{ number_format($item['price'] * $item['quantity'], 2) }} €</p>
                    </div>
                    @endforeach
                </div>

                <div class="summary-totals">
                    <div class="summary-line">
                        <span>Sous-total</span>
                        <span>{{ number_format($total, 2) }} €</span>
                    </div>
                    <div class="summary-line">
                        <span>Livraison</span>
                        <span>Gratuite</span>
                    </div>
                    <div class="summary-line total">
                        <span>Total</span>
                        <span>{{ number_format($total, 2) }} €</span>
                    </div>
                </div>

                <div class="payment-info">
                    <p><strong>Paiement sécurisé</strong></p>
                    <p>Vous serez redirigé vers Stripe pour finaliser votre paiement de manière sécurisée.</p>
                    <div class="payment-icons">
                        <span>🔒 SSL</span>
                        <span>💳 Stripe</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
