@extends('layouts.franchise')

@section('title', 'Payer Facture ' . $facture->numero_facture)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Payer Facture {{ $facture->numero_facture }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('franchise.factures.show', $facture) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la facture
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Formulaire de paiement -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Paiement sécurisé</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-shield-alt me-2"></i>
                        <strong>Paiement sécurisé via Stripe</strong><br>
                        Vos informations de paiement sont cryptées et sécurisées.
                    </div>

                    <form id="payment-form">
                        <div id="payment-element">
                            <!-- Stripe Elements will create form elements here -->
                        </div>
                        
                        <div class="mt-3">
                            <button id="submit-button" class="btn btn-primary btn-lg w-100" disabled>
                                <span id="button-text">
                                    <i class="fas fa-credit-card me-2"></i>
                                    Payer {{ number_format($facture->montant_ttc, 2) }}€
                                </span>
                                <div id="spinner" class="spinner-border spinner-border-sm ms-2" style="display: none;" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </button>
                        </div>
                        
                        <div id="payment-message" class="mt-3" style="display: none;"></div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Résumé de la facture -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Résumé de la facture</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>N° Facture:</span>
                        <strong>{{ $facture->numero_facture }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Type:</span>
                        <span>
                            @if($facture->type === 'commande')
                                Facture de commande
                            @else
                                Redevance ({{ $facture->pourcentage_redevance }}%)
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Date:</span>
                        <span>{{ $facture->date_facture->format('d/m/Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Échéance:</span>
                        <span>{{ $facture->date_echeance->format('d/m/Y') }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Montant HT:</span>
                        <span>{{ number_format($facture->montant_ht, 2) }}€</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        @if($facture->type === 'redevance')
                            <span>TVA (exonéré):</span>
                            <span>0,00€</span>
                        @else
                            <span>TVA (20%):</span>
                            <span>{{ number_format($facture->montant_tva, 2) }}€</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2">
                        <strong>Total TTC:</strong>
                        <strong class="text-primary fs-5">{{ number_format($facture->montant_ttc, 2) }}€</strong>
                    </div>
                </div>
            </div>

            <!-- Sécurité -->
            <div class="card shadow">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-shield-alt text-success me-2"></i>
                        Paiement sécurisé
                    </h6>
                    <p class="card-text small text-muted">
                        Vos données de paiement sont protégées par un cryptage SSL de niveau bancaire.
                        DrivnCook ne stocke jamais vos informations de carte bancaire.
                    </p>
                    <!-- <div class="d-flex justify-content-between">
                        <img src="https://js.stripe.com/v3/fingerprinted/img/visa-729c05c240c4.svg" height="20" alt="Visa">
                        <img src="https://js.stripe.com/v3/fingerprinted/img/mastercard-4d8844094130.svg" height="20" alt="Mastercard">
                        <img src="https://js.stripe.com/v3/fingerprinted/img/amex-a49b82f46c5c.svg" height="20" alt="American Express">
                    </div> -->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Initialiser Stripe (utiliser votre clé publique)
    const stripe = Stripe('{{ config('services.stripe.key') }}');

    let elements;
    let clientSecret;
    let isDemoMode = false;

    // Obtenir le client secret depuis le serveur
    try {
        const response = await fetch(`/franchise/factures/{{ $facture->id }}/paiement/intention`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la création du paiement');
        }

        clientSecret = data.client_secret;
        isDemoMode = data.demo_mode || false;
        
        if (isDemoMode) {
            // Mode démo: formulaire de saisie des informations bancaires
            document.getElementById('payment-element').innerHTML = `
                <div class="alert alert-info">
                    <h5><i class="fas fa-info-circle"></i> Mode Démonstration</h5>
                    <p>Veuillez saisir vos informations bancaires. Ce paiement sera simulé à des fins de démonstration.</p>
                    <p><strong>Montant à payer:</strong> ${data.montant}€</p>
                </div>
                
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="card-number" class="form-label">Numéro de carte bancaire *</label>
                        <input type="text" id="card-number" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19" required>
                        <div class="invalid-feedback">Veuillez saisir un numéro de carte valide</div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6 mb-3">
                        <label for="card-expiry" class="form-label">Date d'expiration *</label>
                        <input type="text" id="card-expiry" class="form-control" placeholder="MM/AA" maxlength="5" required>
                        <div class="invalid-feedback">Format: MM/AA</div>
                    </div>
                    <div class="col-6 mb-3">
                        <label for="card-cvc" class="form-label">CVC *</label>
                        <input type="text" id="card-cvc" class="form-control" placeholder="123" maxlength="4" required>
                        <div class="invalid-feedback">Code à 3 ou 4 chiffres</div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="card-name" class="form-label">Nom sur la carte *</label>
                        <input type="text" id="card-name" class="form-control" placeholder="Nom Prénom" required>
                        <div class="invalid-feedback">Veuillez saisir le nom sur la carte</div>
                    </div>
                </div>
                
                <div class="alert alert-success">
                    <small><i class="fas fa-shield-alt"></i> Vos informations sont sécurisées et ne seront utilisées que pour cette transaction de démonstration.</small>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-university"></i> Informations bancaires DrivnCook</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Bénéficiaire :</strong><br>
                                DrivnCook SAS<br>
                                123 Avenue de la Franchise<br>
                                75001 Paris, France
                            </div>
                            <div class="col-md-6">
                                <strong>Coordonnées bancaires :</strong><br>
                                <strong>IBAN :</strong> FR76 1751 2000 00012 3456 789<br>
                                <strong>BIC :</strong> CCBPFRPPXXX<br>
                                <strong>Banque :</strong> Crédit Coopératif
                            </div>
                        </div>
                        <hr>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Tous les paiements doivent être effectués sur ce compte bancaire. 
                            Référence obligatoire : <strong>{{ $facture->numero_facture }}</strong>
                        </small>
                    </div>
                </div>
            `;
            
            // Ajouter la validation et le formatage automatique
            setupCardFormatting();
            
            document.getElementById('submit-button').disabled = false;
        } else {
            // Initialiser Stripe Elements réel
            elements = stripe.elements({
                clientSecret: clientSecret,
                appearance: {
                    theme: 'stripe',
                    variables: {
                        colorPrimary: '#4e73df',
                    }
                }
            });

            const paymentElement = elements.create('payment');
            paymentElement.mount('#payment-element');

            // Activer le bouton une fois que Elements est prêt
            paymentElement.on('ready', () => {
                document.getElementById('submit-button').disabled = false;
            });
        }

    } catch (error) {
        console.error('Erreur:', error);
        showMessage(`Erreur: ${error.message}`, 'danger');
    }

    // Gérer la soumission du formulaire
    document.getElementById('payment-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        setLoading(true);

        try {
            if (isDemoMode) {
                // Valider les champs du formulaire en mode démo
                if (!validateDemoForm()) {
                    setLoading(false);
                    return;
                }
                
                // Récupérer les informations saisies
                const cardInfo = {
                    number: document.getElementById('card-number').value,
                    expiry: document.getElementById('card-expiry').value,
                    cvc: document.getElementById('card-cvc').value,
                    name: document.getElementById('card-name').value
                };
                
                // Mode démo: simuler un paiement
                await new Promise(resolve => setTimeout(resolve, 2000)); // Simuler le délai de traitement
                
                const confirmResponse = await fetch(`/franchise/factures/{{ $facture->id }}/paiement/confirmer`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        payment_intent_id: clientSecret,
                        card_info: cardInfo
                    })
                });

                const confirmData = await confirmResponse.json();
                
                if (confirmData.success) {
                    showMessage('Paiement simulé effectué avec succès !', 'success');
                    setTimeout(() => {
                        window.location.href = `/franchise/factures/{{ $facture->id }}`;
                    }, 2000);
                } else {
                    showMessage('Erreur lors de la confirmation du paiement.', 'danger');
                    setLoading(false);
                }
            } else {
                // Mode Stripe réel
                if (!stripe || !elements) {
                    return;
                }

                const { error, paymentIntent } = await stripe.confirmPayment({
                    elements,
                    confirmParams: {
                        return_url: `${window.location.origin}/franchise/factures/{{ $facture->id }}`,
                    },
                    redirect: 'if_required'
                });

                if (error) {
                    showMessage(`Erreur: ${error.message}`, 'danger');
                    setLoading(false);
                } else if (paymentIntent.status === 'succeeded') {
                    // Confirmer le paiement côté serveur
                    const confirmResponse = await fetch(`/franchise/factures/{{ $facture->id }}/paiement/confirmer`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            payment_intent_id: paymentIntent.id
                        })
                    });

                    const confirmData = await confirmResponse.json();
                    
                    if (confirmData.success) {
                        showMessage('Paiement effectué avec succès !', 'success');
                        setTimeout(() => {
                            window.location.href = `/franchise/factures/{{ $facture->id }}`;
                        }, 2000);
                    } else {
                        showMessage('Erreur lors de la confirmation du paiement.', 'danger');
                        setLoading(false);
                    }
                }
            }
        } catch (error) {
            console.error('Erreur lors du paiement:', error);
            showMessage('Erreur lors du traitement du paiement.', 'danger');
            setLoading(false);
        }
    });

    function setLoading(isLoading) {
        const submitButton = document.getElementById('submit-button');
        const buttonText = document.getElementById('button-text');
        const spinner = document.getElementById('spinner');

        if (isLoading) {
            submitButton.disabled = true;
            buttonText.style.display = 'none';
            spinner.style.display = 'inline-block';
        } else {
            submitButton.disabled = false;
            buttonText.style.display = 'inline';
            spinner.style.display = 'none';
        }
    }

    function showMessage(message, type = 'info') {
        const messageDiv = document.getElementById('payment-message');
        messageDiv.className = `alert alert-${type}`;
        messageDiv.textContent = message;
        messageDiv.style.display = 'block';
    }

    // Fonction de validation du formulaire démo
    function validateDemoForm() {
        const cardNumber = document.getElementById('card-number')?.value.replace(/\s/g, '');
        const cardExpiry = document.getElementById('card-expiry')?.value;
        const cardCvc = document.getElementById('card-cvc')?.value;
        const cardName = document.getElementById('card-name')?.value.trim();

        let isValid = true;

        // Validation numéro de carte (doit contenir 13-19 chiffres)
        if (!cardNumber || cardNumber.length < 13 || cardNumber.length > 19 || !/^\d+$/.test(cardNumber)) {
            document.getElementById('card-number').classList.add('is-invalid');
            isValid = false;
        } else {
            document.getElementById('card-number').classList.remove('is-invalid');
            document.getElementById('card-number').classList.add('is-valid');
        }

        // Validation date expiration (MM/AA)
        if (!cardExpiry || !/^(0[1-9]|1[0-2])\/\d{2}$/.test(cardExpiry)) {
            document.getElementById('card-expiry').classList.add('is-invalid');
            isValid = false;
        } else {
            // Vérifier que la date n'est pas expirée
            const [month, year] = cardExpiry.split('/');
            const expDate = new Date(2000 + parseInt(year), parseInt(month) - 1);
            const now = new Date();
            
            if (expDate < now) {
                document.getElementById('card-expiry').classList.add('is-invalid');
                isValid = false;
            } else {
                document.getElementById('card-expiry').classList.remove('is-invalid');
                document.getElementById('card-expiry').classList.add('is-valid');
            }
        }

        // Validation CVC (3-4 chiffres)
        if (!cardCvc || !/^\d{3,4}$/.test(cardCvc)) {
            document.getElementById('card-cvc').classList.add('is-invalid');
            isValid = false;
        } else {
            document.getElementById('card-cvc').classList.remove('is-invalid');
            document.getElementById('card-cvc').classList.add('is-valid');
        }

        // Validation nom (au moins 2 caractères)
        if (!cardName || cardName.length < 2) {
            document.getElementById('card-name').classList.add('is-invalid');
            isValid = false;
        } else {
            document.getElementById('card-name').classList.remove('is-invalid');
            document.getElementById('card-name').classList.add('is-valid');
        }

        if (!isValid) {
            showMessage('Veuillez corriger les erreurs dans le formulaire.', 'danger');
        }

        return isValid;
    }

    // Fonction de formatage automatique des champs
    function setupCardFormatting() {
        // Formatage du numéro de carte (ajouter espaces)
        const cardNumberInput = document.getElementById('card-number');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
                let formattedValue = value.replace(/(.{4})/g, '$1 ').trim();
                e.target.value = formattedValue;
            });
        }

        // Formatage de la date d'expiration (MM/AA)
        const cardExpiryInput = document.getElementById('card-expiry');
        if (cardExpiryInput) {
            cardExpiryInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                e.target.value = value;
            });
        }

        // Validation du CVC (chiffres uniquement)
        const cardCvcInput = document.getElementById('card-cvc');
        if (cardCvcInput) {
            cardCvcInput.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/\D/g, '');
            });
        }

        // Validation du nom (lettres et espaces uniquement)
        const cardNameInput = document.getElementById('card-name');
        if (cardNameInput) {
            cardNameInput.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/[^a-zA-ZÀ-ÿ\s]/g, '');
            });
        }
    }
});
</script>
@endsection