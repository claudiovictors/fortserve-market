@extends('layouts.dashboard')

@section('title', 'Abrir loja')

@section('content')
    @php
        $value = fn (string $field, $default = null) => old($field, $application?->{$field} ?? $default);
        $hasPhoto = (bool) $application?->photo_path;
        $hasDocument = (bool) $application?->document_path;

        $step1 = ['applicant_type', 'owner_name', 'document_type', 'document_number', 'photo', 'document'];
        $step2 = ['store_name', 'store_description', 'category_id', 'business_phone', 'business_email', 'province', 'municipality', 'store_address', 'logo', 'banner'];

        $errorStep = 1;
        foreach ($step1 as $field) {
            if ($errors->has($field)) { $errorStep = 1; break; }
        }
        if (! $errors->hasAny($step1)) {
            foreach ($step2 as $field) {
                if ($errors->has($field)) { $errorStep = 2; break; }
            }
        }
        if ($errors->has('terms_accepted')) { $errorStep = 3; }
    @endphp

    <x-dashboard.page-head title="Abrir a minha loja" subtitle="Três passos para começares a vender na Fortserve Market.">
        <x-slot:actions>
            <a href="{{ route('dashboard') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    @if ($application?->isRejected())
        <div class="dash-alert dash-alert--error">
            <i class="bi bi-x-circle-fill"></i>
            <div>
                <strong>O pedido anterior foi rejeitado.</strong>
                {{ $application->rejection_reason }}
                <br><small>Corrige os dados e volta a submeter.</small>
            </div>
        </div>
    @endif

    <div class="wizard" data-wizard data-error-step="{{ $errorStep }}">
        <ol class="wizard__steps">
            <li class="wizard__step {{ $errorStep === 1 ? 'is-active' : '' }}" data-wizard-step="1">
                <span class="wizard__step-num">1</span>
                <span class="wizard__step-label">Responsável</span>
            </li>
            <li class="wizard__step {{ $errorStep === 2 ? 'is-active' : '' }}" data-wizard-step="2">
                <span class="wizard__step-num">2</span>
                <span class="wizard__step-label">Loja</span>
            </li>
            <li class="wizard__step {{ $errorStep === 3 ? 'is-active' : '' }}" data-wizard-step="3">
                <span class="wizard__step-num">3</span>
                <span class="wizard__step-label">Confirmação</span>
            </li>
        </ol>

        <form method="POST" action="{{ route('store-application.store') }}" enctype="multipart/form-data" data-store-form novalidate>
            @csrf

            <div class="dash-card">
                <div class="dash-card__body">
                    {{-- Etapa 1 --}}
                    <section class="wizard__panel {{ $errorStep === 1 ? 'is-active' : '' }}" data-panel="1">
                        <h2 class="dash-card__title" style="margin-bottom:4px">Dados do responsável</h2>
                        <p class="dash-card__subtitle" style="margin-bottom:18px">
                            Identifica quem será responsável pela loja. Os documentos são privados e só visíveis à equipa de administração.
                        </p>

                        <div class="form-grid">
                            <div class="form-field form-field--full">
                                <label class="form-label">Tipo de candidato <span>*</span></label>
                                <div class="form-check">
                                    <input type="radio" id="applicant_owner" name="applicant_type" value="owner"
                                           @checked($value('applicant_type', 'owner') === 'owner') required>
                                    <label for="applicant_owner">Proprietário</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" id="applicant_representative" name="applicant_type" value="representative"
                                           @checked($value('applicant_type', 'owner') === 'representative')>
                                    <label for="applicant_representative">Representante</label>
                                </div>
                                @error('applicant_type')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field form-field--full">
                                <label class="form-label" for="owner_name">Nome completo <span>*</span></label>
                                <input class="form-input" id="owner_name" type="text" name="owner_name" value="{{ $value('owner_name') }}" required maxlength="150">
                                @error('owner_name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="document_type">Tipo de documento <span>*</span></label>
                                <select class="form-select" id="document_type" name="document_type" required>
                                    <option value="bi" @selected($value('document_type', 'bi') === 'bi')>Bilhete de Identidade (BI)</option>
                                    <option value="passport" @selected($value('document_type') === 'passport')>Passaporte</option>
                                </select>
                                @error('document_type')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="document_number">Número do documento <span>*</span></label>
                                <input class="form-input" id="document_number" type="text" name="document_number"
                                       value="{{ $value('document_number') }}" required maxlength="40"
                                       placeholder="Ex.: 000123456LA041">
                                <p class="form-hint" data-document-hint>Para BI usa o formato 000123456LA041. Para passaporte, indica o número completo.</p>
                                @error('document_number')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="photo">Fotografia do responsável {{ $hasPhoto ? '' : '*' }}</label>
                                <label class="upload" for="photo">
                                    <span class="upload__icon"><i class="bi bi-person-badge"></i></span>
                                    <strong>{{ $hasPhoto ? 'Substituir fotografia' : 'Carregar fotografia' }}</strong>
                                    <small>JPG, PNG ou WebP · máx. 3 MB</small>
                                    <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" {{ $hasPhoto ? '' : 'required' }}>
                                </label>
                                @if ($hasPhoto)
                                    <p class="form-hint"><i class="bi bi-check-circle"></i> Já existe uma fotografia no teu pedido. Carrega outra apenas se quiseres substituir.</p>
                                @endif
                                @error('photo')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="document">Cópia do documento {{ $hasDocument ? '' : '*' }}</label>
                                <label class="upload" for="document">
                                    <span class="upload__icon"><i class="bi bi-file-earmark-lock"></i></span>
                                    <strong>{{ $hasDocument ? 'Substituir documento' : 'Carregar documento' }}</strong>
                                    <small>PDF, JPG ou PNG · máx. 5 MB</small>
                                    <input id="document" type="file" name="document" accept="application/pdf,image/jpeg,image/png" {{ $hasDocument ? '' : 'required' }}>
                                </label>
                                @if ($hasDocument)
                                    <p class="form-hint"><i class="bi bi-check-circle"></i> Já existe um documento no teu pedido. Carrega outro apenas se quiseres substituir.</p>
                                @endif
                                @error('document')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </section>

                    {{-- Etapa 2 --}}
                    <section class="wizard__panel {{ $errorStep === 2 ? 'is-active' : '' }}" data-panel="2">
                        <h2 class="dash-card__title" style="margin-bottom:4px">Dados da loja</h2>
                        <p class="dash-card__subtitle" style="margin-bottom:18px">
                            Esta informação será apresentada aos clientes na loja pública.
                        </p>

                        <div class="form-grid">
                            <div class="form-field form-field--full">
                                <label class="form-label" for="store_name">Nome da loja <span>*</span></label>
                                <input class="form-input" id="store_name" type="text" name="store_name" value="{{ $value('store_name') }}" required maxlength="120">
                                @error('store_name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field form-field--full">
                                <label class="form-label" for="store_description">Descrição da loja <span>*</span></label>
                                <textarea class="form-textarea" id="store_description" name="store_description" rows="4" required minlength="20" maxlength="2000" placeholder="O que vendes, há quanto tempo e o que te diferencia.">{{ $value('store_description') }}</textarea>
                                @error('store_description')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="category_id">Categoria principal <span>*</span></label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Seleciona uma categoria</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) $value('category_id') === (string) $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="business_phone">Telefone comercial <span>*</span></label>
                                <input class="form-input" id="business_phone" type="text" name="business_phone" value="{{ $value('business_phone') }}" required maxlength="30" placeholder="+244 9XX XXX XXX">
                                @error('business_phone')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="business_email">Email comercial <span>*</span></label>
                                <input class="form-input" id="business_email" type="email" name="business_email" value="{{ $value('business_email') }}" required maxlength="150">
                                @error('business_email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="province">Província <span>*</span></label>
                                <input class="form-input" id="province" type="text" name="province" value="{{ $value('province') }}" required maxlength="80" placeholder="Ex.: Luanda">
                                @error('province')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="municipality">Município <span>*</span></label>
                                <input class="form-input" id="municipality" type="text" name="municipality" value="{{ $value('municipality') }}" required maxlength="80" placeholder="Ex.: Belas">
                                @error('municipality')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field form-field--full">
                                <label class="form-label" for="store_address">Endereço da loja <span>*</span></label>
                                <input class="form-input" id="store_address" type="text" name="store_address" value="{{ $value('store_address') }}" required maxlength="255" placeholder="Rua, número, bairro, referência">
                                @error('store_address')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="logo">Logótipo</label>
                                <label class="upload" for="logo">
                                    <span class="upload__icon"><i class="bi bi-image"></i></span>
                                    <strong>{{ $application?->logo_path ? 'Substituir logótipo' : 'Carregar logótipo' }}</strong>
                                    <small>JPG, PNG ou WebP · máx. 3 MB</small>
                                    <input id="logo" type="file" name="logo" accept="image/jpeg,image/png,image/webp">
                                </label>
                                @error('logo')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="banner">Banner da loja</label>
                                <label class="upload" for="banner">
                                    <span class="upload__icon"><i class="bi bi-card-image"></i></span>
                                    <strong>{{ $application?->banner_path ? 'Substituir banner' : 'Carregar banner' }}</strong>
                                    <small>JPG, PNG ou WebP · máx. 5 MB</small>
                                    <input id="banner" type="file" name="banner" accept="image/jpeg,image/png,image/webp">
                                </label>
                                @error('banner')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </section>

                    {{-- Etapa 3 --}}
                    <section class="wizard__panel {{ $errorStep === 3 ? 'is-active' : '' }}" data-panel="3">
                        <h2 class="dash-card__title" style="margin-bottom:4px">Confirmação</h2>
                        <p class="dash-card__subtitle" style="margin-bottom:18px">
                            Revê os dados antes de enviar. Podes voltar atrás para corrigir qualquer informação.
                        </p>

                        <div class="summary-box">
                            <div class="summary-section">
                                <h3>Responsável</h3>
                                <dl>
                                    <div><dt>Candidato</dt><dd data-summary="applicant_type">—</dd></div>
                                    <div><dt>Nome</dt><dd data-summary="owner_name">—</dd></div>
                                    <div><dt>Documento</dt><dd data-summary="document_type">—</dd></div>
                                    <div><dt>Número</dt><dd data-summary="document_number">—</dd></div>
                                </dl>
                            </div>

                            <div class="summary-section">
                                <h3>Loja</h3>
                                <dl>
                                    <div><dt>Nome</dt><dd data-summary="store_name">—</dd></div>
                                    <div><dt>Categoria</dt><dd data-summary="category_id">—</dd></div>
                                    <div><dt>Telefone</dt><dd data-summary="business_phone">—</dd></div>
                                    <div><dt>Email</dt><dd data-summary="business_email">—</dd></div>
                                    <div><dt>Província</dt><dd data-summary="province">—</dd></div>
                                    <div><dt>Município</dt><dd data-summary="municipality">—</dd></div>
                                    <div><dt>Endereço</dt><dd data-summary="store_address">—</dd></div>
                                </dl>
                            </div>
                        </div>

                        <div class="form-field" style="margin-top:16px">
                            <label class="form-check">
                                <input type="checkbox" name="terms_accepted" value="1" @checked(old('terms_accepted')) required>
                                <span>
                                    Declaro que os dados e documentos são verdadeiros e aceito os
                                    <a href="{{ route('home.index') }}" target="_blank">termos e condições</a> da Fortserve Market.
                                </span>
                            </label>
                            @error('terms_accepted')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </section>
                </div>

                <div class="dash-card__body" style="padding-top:0">
                    <div class="wizard__nav">
                        <button type="button" class="dash-btn dash-btn--outline" data-wizard-back hidden>
                            <i class="bi bi-arrow-left"></i> Voltar
                        </button>
                        <span style="flex:1"></span>
                        <button type="button" class="dash-btn dash-btn--primary" data-wizard-next>
                            Continuar <i class="bi bi-arrow-right"></i>
                        </button>
                        <button type="submit" class="dash-btn dash-btn--primary" data-wizard-submit hidden>
                            <i class="bi bi-send"></i> Enviar pedido
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
    (function () {
        const wizard = document.querySelector('[data-wizard]');
        if (!wizard) return;

        const form = wizard.querySelector('[data-store-form]');
        const panels = [...wizard.querySelectorAll('[data-panel]')];
        const steps = [...wizard.querySelectorAll('[data-wizard-step]')];
        const nextBtn = wizard.querySelector('[data-wizard-next]');
        const backBtn = wizard.querySelector('[data-wizard-back]');
        const submitBtn = wizard.querySelector('[data-wizard-submit]');
        const documentType = wizard.querySelector('#document_type');
        const documentHint = wizard.querySelector('[data-document-hint]');
        let current = Math.min(3, Math.max(1, parseInt(wizard.dataset.errorStep || '1', 10)));

        function show(step) {
            current = step;

            panels.forEach(panel => panel.classList.toggle('is-active', +panel.dataset.panel === step));
            steps.forEach(item => {
                const n = +item.dataset.wizardStep;
                item.classList.toggle('is-active', n === step);
                item.classList.toggle('is-done', n < step);
            });

            backBtn.hidden = step === 1;
            nextBtn.hidden = step === 3;
            submitBtn.hidden = step !== 3;

            if (step === 3) updateSummary();
        }

        function validate(step) {
            const panel = panels.find(p => +p.dataset.panel === step);
            if (!panel) return true;

            let valid = true;
            const seen = new Set();

            panel.querySelectorAll('input, select, textarea').forEach(field => {
                if (!field.willValidate || field.disabled) return;
                if (field.type === 'radio' && field.name) {
                    if (seen.has(field.name)) return;
                    seen.add(field.name);
                    const group = panel.querySelectorAll(`input[type="radio"][name="${field.name}"]`);
                    if ([...group].some(radio => radio.required) && ![...group].some(radio => radio.checked)) {
                        valid = false;
                        group[0].setCustomValidity('Seleciona uma opção.');
                        group[0].reportValidity();
                    } else {
                        group.forEach(radio => radio.setCustomValidity(''));
                    }
                    return;
                }

                if (!field.checkValidity()) {
                    valid = false;
                    field.reportValidity();
                }
            });

            return valid;
        }

        function clean(value) {
            return value && value.trim() !== '' ? value : '—';
        }

        function updateSummary() {
            const data = new FormData(form);

            wizard.querySelectorAll('[data-summary]').forEach(target => {
                const name = target.dataset.summary;
                let value = data.get(name);

                if (name === 'category_id') {
                    const select = wizard.querySelector('#category_id');
                    value = select?.selectedOptions[0]?.textContent ?? '';
                }

                if (name === 'document_type') {
                    value = value === 'passport' ? 'Passaporte' : 'Bilhete de Identidade';
                }

                if (name === 'applicant_type') {
                    value = value === 'representative' ? 'Representante' : 'Proprietário';
                }

                target.textContent = clean(value);
            });
        }

        nextBtn.addEventListener('click', () => {
            if (!validate(current)) return;
            show(Math.min(3, current + 1));
        });

        backBtn.addEventListener('click', () => show(Math.max(1, current - 1)));

        form.addEventListener('input', () => {
            if (current === 3) updateSummary();
        });

        form.addEventListener('change', () => {
            if (current === 3) updateSummary();
        });

        form.addEventListener('submit', event => {
            if (current !== 3) {
                event.preventDefault();
                show(3);
                return;
            }

            if (!validate(3)) {
                event.preventDefault();
            }
        });

        function syncDocumentHint() {
            if (!documentType || !documentHint) return;
            documentHint.textContent = documentType.value === 'passport'
                ? 'Indica o número completo do passaporte.'
                : 'Para BI usa o formato 000123456LA041.';
        }

        documentType?.addEventListener('change', syncDocumentHint);
        syncDocumentHint();

        show(current);
    })();
    </script>
@endpush
