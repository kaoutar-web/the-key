<div class="search-section-overlay">
    <div class="container">
        <h1 class="hero-title">Votre Portail vers l'Immobilier d'Exception</h1>
        <div class="search-form-container">
            <form action="{{ route('proprietes.index') }}" method="GET" class="row g-2 align-items-center">

                {{-- Boutons Acheter / Louer --}}
                <div class="col-12 mb-4 text-center">
                    <input type="hidden" name="contrat" id="transactionType" value="{{ request('contrat', 'buy') }}">
                    <div class="contract-card-switch ">
                        <button type="button" class="contract-card-btn {{ request('contrat', 'buy') == 'buy' ? 'active' : '' }}" data-type="buy">
                            🏠 Acheter
                        </button>
                        <button type="button" class="contract-card-btn {{ request('contrat') == 'rent' ? 'active' : '' }}" data-type="rent">
                            🔑 Louer
                        </button>
                    </div>
                </div>

                {{-- Localisation --}}
                <div class="col-auto">
                    <input type="text" name="location" placeholder="Ville, quartier ou adresse" class="form-control px-4 py-2 rounded-pill" value="{{ request('location') }}">
                </div>

                {{-- Type de bien --}}
                <div class="col-auto">
                    @if(!empty($propertyTypes))
                        <input placeholder="type-local" list="types_biens" name="type_bien" value="{{ request('type_bien') }}" class="form-control px-4 py-2 rounded-pill">
                        <datalist id="types_biens">
                            @foreach($propertyTypes as $type)
                                @if($type !== null )
                                    <option value="{{ $type }}">
                                @endif
                            @endforeach
                        </datalist>
                    @endif
                </div>

                {{-- Titre ou mot-clé --}}
                <div class="col-auto">
                    <input type="text" name="q" placeholder="Titre, ville, etc." class="form-control px-4 py-2 rounded-pill" value="{{ request('q') }}">
                </div>

                {{-- Bouton rechercher --}}
                <div class="col-auto">
                    <button type="submit" class="btn btn-dark px-4 py-2 rounded-pill fw-bold">
                        🔍 Rechercher
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
    .contract-card-switch {
        display: flex;
        background: #f8f9fa;
        border-radius: 12px;
        max-width: 400px;
        margin: 0 auto 20px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .contract-card-btn {
        flex: 1;
        border: none;
        background: transparent;
        padding: 16px 24px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        position: relative;
        border-radius: 0;
        min-height: 56px;
    }

    .contract-card-btn:first-child {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .contract-card-btn:last-child {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    .contract-card-btn:hover:not(.active) {
        background: rgba(108, 117, 125, 0.1);
        color: #495057;
    }

    .contract-card-btn.active {
        background: #4a5568;
        color: #ffffff;
        box-shadow: none;
        transform: none;
    }

    .contract-card-btn.active::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
    }

    .search-section-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        max-width: 1200px;
        z-index: 10;
        padding: 0 20px;
    }

    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: 3.5rem;
        font-weight: 700;
        color: white;
        text-align: center;
        margin-bottom: 40px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        line-height: 1.3;
    }

    .search-form-container {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .search-tabs {
        display: flex;
        margin-bottom: 30px;
        background: #f8f9fa;
        border-radius: 12px;
        padding: 6px;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .tab-btn {
        flex: 1;
        padding: 14px 20px;
        border: none;
        background: transparent;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 15px;
    }

    .tab-btn.active {
        background: linear-gradient(135deg, #3C507D, #112250);
        color: white;
        box-shadow: 0 4px 12px rgba(60, 80, 125, 0.3);
        transform: translateY(-1px);
    }

    .search-fields-main {
        display: grid;
        grid-template-columns: 2fr 1.5fr 2.5fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .search-field {
        position: relative;
    }

    .input-wrapper,
    .select-wrapper {
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 16px 20px;
        padding-right: 45px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: white;
        font-weight: 500;
    }

    .search-select.custom-select {
        width: 100%;
        padding: 16px 20px;
        padding-right: 45px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: white;
        font-weight: 500;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .search-input:focus,
    .search-select:focus {
        border-color: #3C507D;
        outline: none;
        box-shadow: 0 0 0 4px rgba(60, 80, 125, 0.1);
        transform: translateY(-1px);
    }

    .input-icon,
    .select-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        pointer-events: none;
        font-size: 14px;
    }

    .search-btn {
        width: 100%;
        padding: 16px 20px;
        background: linear-gradient(135deg, #3C507D, #112250);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-size: 15px;
        box-shadow: 0 4px 15px rgba(60, 80, 125, 0.3);
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(60, 80, 125, 0.4);
    }

    .rental-period-container {
        margin-bottom: 20px;
    }

    .rental-period {
        display: flex;
        justify-content: space-around;
        width: 100%;
        background: #f8f9fa;
        border-radius: 12px;
        padding: 6px;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .period-btn {
        flex: 1;
        margin: 0 4px;
        padding: 12px 20px;
        border: none;
        background: transparent;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 600;
        color: #6c757d;
    }

    .period-btn.active {
        background: #3C507D;
        color: white;
        box-shadow: 0 2px 8px rgba(60, 80, 125, 0.3);
        transform: translateY(-1px);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .search-fields-main {
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .search-btn-field {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
            margin-bottom: 30px;
        }
        .search-form-container {
            padding: 25px;
        }
        .search-fields-main {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .contract-card-switch {
            max-width: 350px;
        }
        .contract-card-btn {
            padding: 14px 20px;
            font-size: 15px;
            min-height: 50px;
        }
    }

    @media (max-width: 480px) {
        .contract-card-switch {
            max-width: 300px;
        }
        .contract-card-btn {
            padding: 12px 16px;
            font-size: 14px;
            min-height: 48px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const contractButtons = document.querySelectorAll('.contract-card-btn');
        const contractInput = document.getElementById('transactionType');

        contractButtons.forEach(button => {
            button.addEventListener('click', function () {
                // Retirer la classe active de tous les boutons
                contractButtons.forEach(b => b.classList.remove('active'));

                // Ajouter la classe active au bouton cliqué
                this.classList.add('active');

                // Mettre à jour la valeur du champ caché
                contractInput.value = this.dataset.type;

                // Optionnel : déclencher un événement personnalisé
                const event = new CustomEvent('contractTypeChanged', {
                    detail: { type: this.dataset.type }
                });
                document.dispatchEvent(event);
            });
        });

        // Gestion des onglets (si présents)
        const tabBtns = document.querySelectorAll('.tab-btn');
        const transactionType = document.getElementById('transactionType');
        const rentalPeriodContainer = document.querySelector('.rental-period-container');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                transactionType.value = this.dataset.type;

                if (this.dataset.type === 'rent') {
                    if (rentalPeriodContainer) {
                        rentalPeriodContainer.style.display = 'block';
                    }
                } else {
                    if (rentalPeriodContainer) {
                        rentalPeriodContainer.style.display = 'none';
                    }
                }
            });
        });

        // Gestion des boutons de période
        const periodBtns = document.querySelectorAll('.period-btn');
        const rentalPeriodInput = document.getElementById('rentalPeriod');

        periodBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                periodBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                if (rentalPeriodInput) {
                    rentalPeriodInput.value = this.dataset.period;
                }
            });
        });
    });
</script>
