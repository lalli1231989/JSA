<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="bg-blue-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white">{{ __('Ajouter une police') }}</h2>
                </div>

                <form action="{{ route('policies.store') }}" method="POST" class="p-6 space-y-6" id="policyForm">
                    @csrf

                    <!-- Assuré -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">{{ __('Données de l\'assuré') }}</h3>

                        <div class="mb-4 relative">
                            <label class="block text-sm font-medium text-gray-700">{{ __('Recherche rapide (Attestation / CIN / Police / véhicule)') }}</label>
                            <div class="flex gap-2">
                                <input type="text" id="clientSearch" placeholder="{{ __('Tapez pour rechercher...') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm" autocomplete="off">
                                <button type="button" onclick="clearClient()"
                                    class="mt-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">{{ __('Nouvel assuré') }}</button>
                            </div>
                            <div id="searchResults" class="absolute z-50 w-full bg-white border rounded-lg shadow-xl hidden max-h-48 overflow-y-auto mt-1"></div>
                            <input type="hidden" name="client_id" id="client_id">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Nom complet') }} *</label>
                                <input type="text" name="full_name" id="full_name" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Téléphone 1') }} *</label>
                                <input type="text" name="phone" id="phone" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Téléphone 2') }}</label>
                                <input type="text" name="phone2" id="phone2"
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('CIN') }}</label>
                                <input type="text" name="id_card_number" id="id_card_number"
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">{{ __('Notes') }}</label>
                            <textarea name="client_notes" id="client_notes" rows="2"
                                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm"></textarea>
                        </div>
                    </div>

                    <!-- Police -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">{{ __('Données de la police') }}</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('N° Police') }} *</label>
                                <input type="text" name="policy_number" id="policy_number" required value="{{ old('policy_number') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ __('N° Attestation') }} <span id="certificateRequiredMark">*</span>
                                </label>
                                <input type="text" name="certificate_number" id="certificate_number" required value="{{ old('certificate_number') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                <p class="mt-1 text-xs text-gray-500">{{ __('Doit correspondre à un numéro disponible dans le stock d\'attestations') }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Assureur') }} *</label>
                                <select name="insurance_company_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="">{{ __('Choisir l\'assureur') }}</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Type d\'assurance') }} *</label>
                                <select name="insurance_type_id" id="insurance_type_id" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm" onchange="onTypeChange()">
                                    <option value="">{{ __('Choisir le type') }}</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}" data-name="{{ strtolower($type->name) }}" data-is-vehicle="{{ $type->is_vehicle_insurance ? '1' : '0' }}">{{ $type->localized_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Véhicule') }} <span id="vehicleRequiredMark">*</span></label>
                                <div class="flex gap-2">
                                    <input type="text" name="vehicle_plate" id="vehicle_plate" required
                                        class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                    <button type="button" id="addVehicleBtn" onclick="addVehicleField()"
                                        class="mt-1 bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg hidden">+</button>
                                </div>
                                <div id="extraVehicles" class="mt-2 space-y-2"></div>
                                <p id="flotteError" class="text-red-500 text-xs mt-1 hidden">{{ __('Flotte nécessite au moins 2 véhicules') }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Prime') }} (DH) *</label>
                                <input type="number" name="price" id="price" step="0.01" min="0" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Type de paiement') }} *</label>
                                <select name="payment_type" id="payment_type" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm" onchange="onPaymentTypeChange()">
                                    <option value="full">{{ __('Comptant') }}</option>
                                    <option value="installment_2x">{{ __('2x (+17 DH)') }}</option>
                                    <option value="installment_3x">{{ __('3x (+34 DH)') }}</option>
                                    <option value="installment_4x">{{ __('4x (+51 DH)') }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Statut de paiement') }} *</label>
                                <select name="payment_status" id="payment_status" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="paid">{{ __('Payé') }}</option>
                                    <option value="partial">{{ __('Partiel') }}</option>
                                    <option value="debt">{{ __('Dette') }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Montant payé') }} (DH)</label>
                                <input type="number" name="amount_paid" id="amount_paid" step="0.01" min="0"
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Caisse de réception') }}</label>
                                <select name="cash_box_id" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="">{{ __('Caisse par défaut') }}</option>
                                    @foreach($cashBoxes as $box)
                                        <option value="{{ $box->id }}">{{ $box->name }} - {{ $box->type_label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Date d\'effet') }} *</label>
                                <input type="date" name="start_date" id="start_date" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('Date d\'échéance') }} *</label>
                                <input type="date" name="end_date" id="end_date" required
                                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm">
                            </div>
                        </div>

                        <!-- أزرار المدة -->
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="text-sm text-gray-500 self-center ml-2">{{ __('Durée') }}:</span>
                            <button type="button" onclick="setDuration(1)" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm font-bold border">1 {{ __('mois') }}</button>
                            <button type="button" onclick="setDuration(3)" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm font-bold border">3 {{ __('mois') }}</button>
                            <button type="button" onclick="setDuration(6)" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm font-bold border">6 {{ __('mois') }}</button>
                            <button type="button" onclick="setDuration(12)" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm font-bold border">1 {{ __('an') }}</button>
                            <button type="button" onclick="setDuration(0)" class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded text-sm font-bold border">{{ __('Autre (manuel)') }}</button>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">{{ __('Notes') }}</label>
                            <textarea name="notes" rows="2"
                                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 pt-4">
                        <a href="{{ route('policies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg">{{ __('Annuler') }}</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg">{{ __('Enregistrer') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ─── البحث الفوري ───
        const searchInput = document.getElementById('clientSearch');
        const resultsDiv = document.getElementById('searchResults');
        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            if (query.length < 2) { resultsDiv.classList.add('hidden'); return; }

            searchTimeout = setTimeout(() => {
                fetch('/clients/search?q=' + encodeURIComponent(query))
                    .then(r => {
                        if (!r.ok) throw new Error('Status: ' + r.status);
                        return r.json();
                    })
                    .then(data => {
                        resultsDiv.innerHTML = '';
                        if (data.length === 0) {
                            resultsDiv.innerHTML = '<div class="p-3 text-gray-500 text-sm text-center">{{ __('Aucun résultat') }}</div>';
                        } else {
                            data.forEach(client => {
                                const div = document.createElement('div');
                                div.className = 'p-3 hover:bg-blue-50 cursor-pointer border-b text-sm';
                                const name = document.createElement('div');
                                name.className = 'font-bold text-gray-800';
                                name.textContent = client.full_name || '-';

                                const details = document.createElement('div');
                                details.className = 'text-gray-500 text-xs';
                                details.textContent = '{{ __('Téléphone') }}: ' + (client.phone || '-') + ' | CIN: ' + (client.id_card_number || '-');

                                div.appendChild(name);
                                div.appendChild(details);
                                div.onclick = () => selectClient(client);
                                resultsDiv.appendChild(div);
                            });
                        }
                        resultsDiv.classList.remove('hidden');
                    })
                    .catch(err => {
                        resultsDiv.innerHTML = '<div class="p-3 text-red-500 text-sm text-center">{{ __('Erreur de connexion') }}</div>';
                        resultsDiv.classList.remove('hidden');
                    });
            }, 300);
        });

        function selectClient(client) {
            document.getElementById('client_id').value = client.id;
            document.getElementById('full_name').value = client.full_name;
            document.getElementById('phone').value = client.phone || '';
            document.getElementById('phone2').value = client.phone2 || '';
            document.getElementById('id_card_number').value = client.id_card_number || '';
            document.getElementById('client_notes').value = client.notes || '';
            document.getElementById('clientSearch').value = client.full_name;
            resultsDiv.classList.add('hidden');
        }

        function clearClient() {
            document.getElementById('client_id').value = '';
            ['full_name','phone','phone2','id_card_number','client_notes','clientSearch'].forEach(id => {
                document.getElementById(id).value = '';
            });
            resultsDiv.classList.add('hidden');
        }

        // ─── Flotte ───
        function onTypeChange() {
            const select = document.getElementById('insurance_type_id');
            const typeName = (select.options[select.selectedIndex].getAttribute('data-name') || '').toLowerCase();
            const isVehicle = (select.options[select.selectedIndex].getAttribute('data-is-vehicle') || '1') === '1';
            const isFlotte = typeName.includes('flotte');
            document.getElementById('addVehicleBtn').classList.toggle('hidden', !isFlotte);
            if (!isFlotte) document.getElementById('extraVehicles').innerHTML = '';
            updateVehicleRequiredFields(isVehicle);
        }

        function updateVehicleRequiredFields(isVehicle) {
            const vehicleInput = document.getElementById('vehicle_plate');
            const certificateInput = document.getElementById('certificate_number');
            const vehicleMark = document.getElementById('vehicleRequiredMark');
            const certificateMark = document.getElementById('certificateRequiredMark');

            vehicleInput.required = isVehicle;
            certificateInput.required = isVehicle;
            vehicleMark.style.display = isVehicle ? 'inline' : 'none';
            certificateMark.style.display = isVehicle ? 'inline' : 'none';
        }

        function addVehicleField() {
            const container = document.getElementById('extraVehicles');
            const div = document.createElement('div');
            div.className = 'flex gap-2';
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'vehicle_plates[]';
            input.placeholder = '{{ __('Véhicule supplémentaire') }}';
            input.required = true;
            input.className = 'block w-full border-gray-300 rounded-lg shadow-sm';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg';
            removeButton.textContent = '×';
            removeButton.addEventListener('click', () => div.remove());

            div.appendChild(input);
            div.appendChild(removeButton);
            container.appendChild(div);
        }

        // ─── الدفع التلقائي ───
        function onPaymentTypeChange() {
            const type = document.getElementById('payment_type').value;
            const status = document.getElementById('payment_status');
            if (type === 'full') status.value = 'paid';
            else status.value = 'partial';
        }

        // ─── أزرار المدة ───
        function setDuration(months) {
            const startVal = document.getElementById('start_date').value;
            if (!startVal) { alert('{{ __('Choisir la date d\'effet d\'abord') }}'); return; }
            if (months === 0) { document.getElementById('end_date').focus(); return; }

            const start = new Date(startVal);
            const end = new Date(start);
            end.setMonth(end.getMonth() + months);
            if (end.getDate() !== start.getDate()) end.setDate(0);

            document.getElementById('end_date').value = end.toISOString().split('T')[0];
        }

        // ─── التحقق من Flotte ───
        document.getElementById('policyForm').addEventListener('submit', function(e) {
            const typeSelect = document.getElementById('insurance_type_id');
            const typeName = (typeSelect.options[typeSelect.selectedIndex].getAttribute('data-name') || '').toLowerCase();

            if (typeName.includes('flotte')) {
                const extras = document.querySelectorAll('input[name="vehicle_plates[]"]');
                const validCount = Array.from(extras).filter(i => i.value.trim() !== '').length;
                if (validCount < 1) {
                    document.getElementById('flotteError').classList.remove('hidden');
                    e.preventDefault();
                    return false;
                }
            }
            document.getElementById('flotteError').classList.add('hidden');
        });

        // إخفاء نتائج البحث عند النقر خارجها
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#clientSearch') && !e.target.closest('#searchResults')) {
                resultsDiv.classList.add('hidden');
            }
        });

        onTypeChange();
    </script>
</x-app-layout>
